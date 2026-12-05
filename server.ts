import http from 'node:http';
import fs from 'node:fs';
import path from 'node:path';
import dns from 'node:dns/promises';
import net from 'node:net';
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

      if (pathname === '/api/kompakbima/partner-logo' && (req.method || 'GET').toUpperCase() === 'GET') {
        const served = await handlePartnerLogoProxy(res);
        if (served) return;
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

const partnerLogoCache = new Map<string, { contentType: string; bytes: Buffer; cachedAt: number }>();

function isPrivateOrLoopbackIp(ip: string): boolean {
  if (net.isIPv4(ip)) {
    const parts = ip.split('.').map(Number);
    if (parts[0] === 10 || parts[0] === 127 || parts[0] === 0) return true;
    if (parts[0] === 169 && parts[1] === 254) return true;
    if (parts[0] === 172 && parts[1] >= 16 && parts[1] <= 31) return true;
    if (parts[0] === 192 && parts[1] === 168) return true;
    if (parts[0] === 100 && parts[1] >= 64 && parts[1] <= 127) return true;
    return false;
  }
  const low = ip.toLowerCase();
  return low === '::1' || low === '::' || low.startsWith('fc') || low.startsWith('fd') || low.startsWith('fe80') || low.startsWith('::ffff:127.');
}

async function handlePartnerLogoProxy(res: http.ServerResponse): Promise<boolean> {
  try {
    const cfgPath = path.resolve(rootDir, 'storage/webmaster-config.json');
    if (!fs.existsSync(cfgPath)) return false;
    const raw = JSON.parse(fs.readFileSync(cfgPath, 'utf8'));
    const events = Array.isArray(raw?.events) ? raw.events : [];
    const kpb = events.find((e: { slug?: string }) => e?.slug === 'kompakbima');
    const logoUrl = typeof kpb?.partner?.logoUrl === 'string' ? kpb.partner.logoUrl.trim() : '';
    if (!logoUrl) {
      res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
      res.end('Not found');
      return true;
    }

    if (!/^https?:\/\//i.test(logoUrl)) {
      const rel = logoUrl.replace(/^\/+/, '');
      if (!rel.startsWith('assets/') || rel.includes('..')) {
        res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('Not found');
        return true;
      }
      const candidate = path.resolve(rootDir, rel);
      if (!candidate.startsWith(assetsDir + path.sep) || !fs.existsSync(candidate)) {
        res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('Not found');
        return true;
      }
      const ext = path.extname(candidate).toLowerCase();
      const buf = fs.readFileSync(candidate);
      res.writeHead(200, {
        'Content-Type': staticMimeTypes[ext] || 'image/png',
        'Content-Length': String(buf.length),
        'Cache-Control': 'public, max-age=300',
      });
      res.end(buf);
      return true;
    }

    const parsed = new URL(logoUrl);
    if (parsed.protocol !== 'http:' && parsed.protocol !== 'https:') {
      res.writeHead(400, { 'Content-Type': 'text/plain; charset=utf-8' });
      res.end('Invalid URL');
      return true;
    }
    const host = parsed.hostname.toLowerCase();
    if (!host || host === 'localhost' || host.endsWith('.local')) {
      res.writeHead(403, { 'Content-Type': 'text/plain; charset=utf-8' });
      res.end('Forbidden host');
      return true;
    }

    const cached = partnerLogoCache.get(logoUrl);
    if (cached && Date.now() - cached.cachedAt < 600_000) {
      res.writeHead(200, {
        'Content-Type': cached.contentType,
        'Content-Length': String(cached.bytes.length),
        'Cache-Control': 'public, max-age=300',
      });
      res.end(cached.bytes);
      return true;
    }

    const lookedUp = await dns.lookup(host, { all: true });
    if (lookedUp.some((entry) => isPrivateOrLoopbackIp(entry.address))) {
      res.writeHead(403, { 'Content-Type': 'text/plain; charset=utf-8' });
      res.end('Forbidden IP');
      return true;
    }

    const upstream = await fetch(logoUrl, {
      signal: AbortSignal.timeout(6000),
      redirect: 'manual',
      headers: { 'User-Agent': 'KOMPAKBIMA-Portal/1.0' },
    });
    if (!upstream.ok) {
      res.writeHead(502, { 'Content-Type': 'text/plain; charset=utf-8' });
      res.end('Upstream fetch failed');
      return true;
    }
    const cType = (upstream.headers.get('content-type') || '').split(';')[0].trim().toLowerCase();
    if (!['image/png', 'image/jpeg', 'image/webp', 'image/gif'].includes(cType)) {
      res.writeHead(415, { 'Content-Type': 'text/plain; charset=utf-8' });
      res.end('Unsupported image type');
      return true;
    }
    const arrBuf = await upstream.arrayBuffer();
    if (arrBuf.byteLength === 0 || arrBuf.byteLength > 3 * 1024 * 1024) {
      res.writeHead(413, { 'Content-Type': 'text/plain; charset=utf-8' });
      res.end('Image too large');
      return true;
    }
    const buf = Buffer.from(arrBuf);
    partnerLogoCache.set(logoUrl, { contentType: cType, bytes: buf, cachedAt: Date.now() });
    res.writeHead(200, {
      'Content-Type': cType,
      'Content-Length': String(buf.length),
      'Cache-Control': 'public, max-age=300',
    });
    res.end(buf);
    return true;
  } catch (err) {
    console.error('Partner logo proxy error:', err);
    return false;
  }
}

startServer().catch((err) => {
  console.error('Gagal memulai PHP WebAssembly server:', err);
  process.exit(1);
});
