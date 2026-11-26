<?php
declare(strict_types=1);

$site = get_site_config();
$events = get_all_events();
?>
    </main>

    <footer id="kontak" class="relative z-10 border-t border-white/[0.07] bg-brand-darker/80 pt-12 pb-8 px-4 sm:px-8">
      <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-10 border-b border-white/[0.06]">
          <div class="md:col-span-5">
            <h4 class="font-heading font-extrabold text-sm text-white tracking-wide mb-3">
              <?= e($site['eventName']) ?>
            </h4>
            <p class="text-sm text-brand-lavender leading-relaxed max-w-sm">
              <?= e($site['websiteNote']) ?>. Diselenggarakan sebagai wadah kreativitas, prestasi akademik, dan syiar pelajar Islami di Tulungagung dan sekitarnya.
            </p>
          </div>

          <div class="md:col-span-4">
            <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-white/90 mb-3">
              Cabang Lomba
            </h4>
            <ul class="space-y-2 text-sm">
              <?php foreach ($events as $ev): ?>
                <li>
                  <a href="<?= e(app_url($ev['routePath'])) ?>" class="text-brand-lavender hover:text-brand-mint transition-colors inline-flex items-center gap-2">
                    <span><?= e($ev['title']) ?></span>
                    <?php if (!empty($ev['isStandalonePortal'])): ?>
                      <span class="text-xs text-brand-mint/80">
                        <?= $ev['status'] === 'coming-soon' ? '· Segera Hadir' : '· Portal Khusus' ?>
                      </span>
                    <?php endif; ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="md:col-span-3">
            <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-white/90 mb-3">
              Sekretariat Panitia
            </h4>
            <address class="not-italic space-y-2 text-sm text-brand-lavender">
              <p><?= e($site['address']) ?></p>
              <p class="tabular-nums">Telp/WA: <?= e($site['secretariatPhone']) ?></p>
              <p>Email: <?= e($site['secretariatEmail']) ?></p>
              <p>Instagram: <?= e($site['instagramHandle']) ?></p>
            </address>
          </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-brand-lavender/75">
          <p class="font-heading font-semibold tracking-wide">
            &copy; <?= e($site['year']) ?> Panitia MILAD Ke-31 <?= e($site['schoolName']) ?>
          </p>
          <p class="font-heading font-semibold text-brand-mint">
            <?= e($site['city']) ?>
          </p>
        </div>
      </div>
    </footer>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var btn = document.getElementById('mobile-menu-toggle');
        var drawer = document.getElementById('mobile-nav-drawer');
        if (btn && drawer) {
          btn.addEventListener('click', function () {
            var isOpen = !drawer.classList.contains('hidden');
            drawer.classList.toggle('hidden', isOpen);
            btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
          });
          drawer.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
              drawer.classList.add('hidden');
              btn.setAttribute('aria-expanded', 'false');
            });
          });
        }
      });
    </script>
  </body>
</html>
