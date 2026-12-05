import http from 'node:http';
import fs from 'node:fs';
import path from 'node:path';
import { PHP, PHPRequestHandler, type HTTPMethod } from '@php-wasm/universal';
import { loadNodeRuntime, createNodeFsMountHandler } from '@php-wasm/node';

const port = Number(process.env.PORT) || 3000;
const rootDir = process.cwd();
const assetsDir = path.resolve(rootDir, 'assets');
const docRoot = '/var/www/html';

const staticMimeTypes: Record<string, string> = {
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.webp': 'image/webp',
  '.svg': 'image/svg+xml',
  '.pdf': 'application/pdf',
  '.js': 'application/javascript; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.json': 'application/json; charset=utf-8',
};

const blockedPrefixes = ['/app/', '/storage/', '/node_modules/'];
const blockedExactPaths = new Set([
  '/app',
  '/storage',
  '/node_modules',
  '/.env',
  '/.env.example',
  '/.htaccess',
  '/.gitignore',
  '/package.json',
  '/package-lock.json',
  '/server.ts',
  '/metadata.json',
  '/schema.sql',
]);

async function createPhpHandler(): Promise<PHPRequestHandler> {
  const runtime = await loadNodeRuntime('8.3', {
    emscriptenOptions: {
      processId: 1,
    },
  });
  const php = new PHP(runtime);
  php.mkdirTree(docRoot);
  php.mount(docRoot, createNodeFsMountHandler(rootDir));
  php.chdir(docRoot);

  const handler = new PHPRequestHandler({
    php,
    documentRoot: docRoot,
    absoluteUrl: process.env.APP_URL || `http://localhost:${port}`,
    cookieStore: false,
    getFileNotFoundAction: () => ({
      type: 'internal-redirect',
      uri: '/index.php',
    }),
  });

  return handler;
}

function readRequestBody(req: http.IncomingMessage): Promise<Uint8Array> {
  return new Promise((resolve, reject) => {
    const chunks: Buffer[] = [];
    req.on('data', (chunk: Buffer) => chunks.push(chunk));
    req.on('end', () => resolve(new Uint8Array(Buffer.concat(chunks))));
    req.on('error', reject);
  });
}

async function startServer() {
  const phpHandler = await createPhpHandler();

  const server = http.createServer(async (req, res) => {
    try {
      const rawUrl = req.url || '/';
      const pathname = decodeURIComponent(rawUrl.split('?')[0] || '/');
      const lowerPath = pathname.toLowerCase();

      if (
        lowerPath.startsWith('/.env') ||
        blockedExactPaths.has(lowerPath) ||
        blockedPrefixes.some((p) => lowerPath.startsWith(p))
      ) {
        res.writeHead(403, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('403 Forbidden');
        return;
      }

      if (pathname.startsWith('/assets/')) {
        const relPath = pathname.slice('/assets/'.length);
        const candidate = path.resolve(assetsDir, relPath);
        if (
          candidate.startsWith(assetsDir + path.sep) &&
          fs.existsSync(candidate) &&
          fs.statSync(candidate).isFile()
        ) {
          const ext = path.extname(candidate).toLowerCase();
          const stat = fs.statSync(candidate);
          res.writeHead(200, {
            'Content-Type': staticMimeTypes[ext] || 'application/octet-stream',
            'Content-Length': String(stat.size),
            'Cache-Control': 'public, max-age=3600',
          });
          fs.createReadStream(candidate).pipe(res);
          return;
        }
        res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('Asset not found');
        return;
      }

      const method = (req.method || 'GET').toUpperCase() as HTTPMethod;
      const forwardHeaders: Record<string, string> = {};
      for (const [k, v] of Object.entries(req.headers)) {
        if (v === undefined) continue;
        forwardHeaders[k] = Array.isArray(v) ? v.join('; ') : v;
      }

      const body = ['POST', 'PUT', 'PATCH', 'DELETE'].includes(method)
        ? await readRequestBody(req)
        : undefined;

      const phpResponse = await phpHandler.request({
        method,
        url: rawUrl,
        headers: forwardHeaders,
        body,
      });

      const outHeaders: http.OutgoingHttpHeaders = {};
      for (const [key, values] of Object.entries(phpResponse.headers)) {
        if (!values || values.length === 0) continue;
        const lowerKey = key.toLowerCase();
        if (lowerKey === 'status' || lowerKey === 'transfer-encoding') continue;
        outHeaders[key] = lowerKey === 'set-cookie' ? values : values.join(', ');
      }

      const status = phpResponse.httpStatusCode || 200;
      const payload = Buffer.from(phpResponse.bytes);
      res.writeHead(status, outHeaders);
      res.end(payload);
    } catch (err) {
      console.error('PHP Request Error:', err);
      res.writeHead(500, { 'Content-Type': 'text/plain; charset=utf-8' });
      res.end('Internal PHP Runner Error');
    }
  });

  server.listen(port, '0.0.0.0', () => {
    console.log(`Server PHP 8.3 (WebAssembly) berjalan pada port ${port}`);
  });
}

startServer().catch((err) => {
  console.error('Gagal memulai PHP WebAssembly server:', err);
  process.exit(1);
});
