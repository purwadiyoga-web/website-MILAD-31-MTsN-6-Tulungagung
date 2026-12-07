<?php
declare(strict_types=1);

$site = $site ?? get_site_config();
$events = $events ?? get_all_events(false);
$readyJuknisEvents = array_values(array_filter($events, fn($ev) => !empty($ev['juknis']['pdfUrl'])));
$pendingJuknisEvents = array_values(array_filter($events, fn($ev) => empty($ev['juknis']['pdfUrl'])));
$hideFooter = $hideFooter ?? false;
?>
    </main>

    <?php if (empty($hideFooter)): ?>
    <footer id="kontak" class="no-print relative z-10 border-t border-th-border bg-th-surface-alt/80 pt-12 pb-8 px-4 sm:px-8">
      <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 md:gap-6 lg:gap-8 pb-10 border-b border-th-border">
          <div class="md:col-span-4 min-w-0">
            <h4 class="font-heading font-extrabold text-sm text-th-ink tracking-wide mb-3">
              <?= e($site['eventName']) ?>
            </h4>
            <p class="text-sm text-th-ink-muted leading-relaxed max-w-sm">
              <?= e($site['websiteNote']) ?>. Diselenggarakan sebagai wadah kreativitas, prestasi akademik, dan syiar pelajar Islami di Tulungagung dan sekitarnya.
            </p>
            <?php if (!empty($site['whatsappGroupEnabled']) && !empty($site['whatsappGroupUrl'])): ?>
              <div class="mt-4">
                <a href="<?= e($site['whatsappGroupUrl']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-mint/15 hover:bg-brand-mint/25 border border-brand-mint/40 text-xs font-heading font-bold text-th-accent-ink transition-colors">
                  <span><?= e($site['whatsappGroupLabel'] ?: 'Gabung Grup WhatsApp Resmi') ?></span>
                </a>
              </div>
            <?php endif; ?>
          </div>

          <div class="md:col-span-4 min-w-0">
            <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-th-ink/90 mb-3">
              Cabang Lomba
            </h4>
            <ul class="space-y-2 text-sm">
              <?php foreach ($events as $ev): ?>
                <?php $regMeta = get_registration_status_meta($ev); ?>
                <li>
                  <a href="<?= e(app_url($ev['routePath'])) ?>" class="text-th-ink-muted hover:text-th-accent-ink transition-colors inline-flex flex-wrap items-center gap-x-2 gap-y-0.5">
                    <span><?= e($ev['title']) ?></span>
                    <?php if (!$regMeta['isOpen']): ?>
                      <span class="text-[11px] text-amber-600 dark:text-amber-300">· <?= e($regMeta['label']) ?></span>
                    <?php elseif (!empty($ev['isStandalonePortal'])): ?>
                      <span class="text-xs text-th-accent-ink">· Portal Khusus</span>
                    <?php endif; ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="md:col-span-4 min-w-0">
            <h4 class="font-heading font-bold text-xs uppercase tracking-wider text-th-ink/90 mb-3">
              Sekretariat Panitia
            </h4>
            <address class="not-italic space-y-2 text-sm text-th-ink-muted break-words">
              <p><?= e($site['address']) ?></p>
              <p class="tabular-nums">
                CP <?= e($site['editionLabel']) ?>: <strong class="text-th-ink"><?= e($site['secretariatContactPerson'] ?? 'Bapak Komari') ?></strong>
                (<a href="<?= e($site['secretariatWhatsappUrl'] ?? format_whatsapp_url((string)($site['secretariatPhone'] ?? ''))) ?>" target="_blank" rel="noopener noreferrer" class="text-th-accent-ink hover:underline font-mono"><?= e($site['secretariatPhone']) ?></a>)
              </p>
              <?php
                $cp2Name = trim((string)($site['secretariatContactPerson2'] ?? ''));
                $cp2Phone = trim((string)($site['secretariatPhone2'] ?? ''));
                $cp2WaUrl = !empty($site['secretariatWhatsappUrl2']) && $site['secretariatWhatsappUrl2'] !== '#'
                  ? (string)$site['secretariatWhatsappUrl2']
                  : format_whatsapp_url($cp2Phone);
              ?>
              <?php if ($cp2Name !== '' || $cp2Phone !== ''): ?>
                <p class="tabular-nums">
                  CP <?= e($site['editionLabel']) ?> (2): <strong class="text-th-ink"><?= e($cp2Name !== '' ? $cp2Name : 'Bu Efi Zuliantika') ?></strong>
                  <?php if ($cp2Phone !== ''): ?>
                    (<a href="<?= e($cp2WaUrl) ?>" target="_blank" rel="noopener noreferrer" class="text-th-accent-ink hover:underline font-mono"><?= e($cp2Phone) ?></a>)
                  <?php endif; ?>
                </p>
              <?php endif; ?>
              <?php
                $officialWebUrl = trim((string)($site['officialWebsite'] ?? 'https://mtsn6tulungagung.sch.id'));
                $officialWebLabel = preg_replace('#^https?://#i', '', rtrim($officialWebUrl, '/')) ?: 'mtsn6tulungagung.sch.id';
              ?>
              <?php if ($officialWebUrl !== ''): ?>
                <p class="text-[13px] md:text-xs lg:text-[13.5px] whitespace-nowrap">
                  Website Resmi:
                  <a href="<?= e($officialWebUrl) ?>" target="_blank" rel="noopener noreferrer" class="text-th-accent-ink hover:underline font-semibold whitespace-nowrap"><?= e($officialWebLabel) ?></a>
                </p>
              <?php endif; ?>
            </address>
          </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-th-ink-subtle">
          <p class="font-heading font-semibold tracking-wide">
            &copy; <?= e($site['year']) ?> Panitia <?= e(strtoupper((string)$site['editionLabel'])) ?> <?= e($site['schoolName']) ?>
          </p>
          <p class="font-heading font-semibold text-th-accent-ink">
            <?= e($site['city']) ?>
          </p>
        </div>
      </div>
    </footer>

    <!-- Floating Back-to-Top Button -->
    <button id="btn-back-to-top" type="button" aria-label="Kembali ke atas" title="Kembali ke atas" class="no-print fixed bottom-5 right-5 z-40 inline-flex items-center justify-center w-10 h-10 rounded-full bg-th-surface/95 hover:bg-brand-mint text-th-ink hover:text-brand-darker border border-th-border-strong shadow-lg backdrop-blur-sm opacity-0 pointer-events-none translate-y-3 transition-all duration-200">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
    </button>

    <!-- Popup Download Juknis Resmi (hanya terbuka saat tombol/menu diklik) -->
    <div id="juknis-home-popup" class="hidden opacity-0 transition-opacity duration-200 fixed inset-0 z-[70] bg-black/75 backdrop-blur-sm flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="juknis-home-popup-title">
      <div id="juknis-home-popup-card" class="relative w-full max-w-2xl max-h-[90vh] flex flex-col rounded-2xl bg-th-surface border border-th-border-strong shadow-2xl overflow-hidden opacity-0 scale-95 translate-y-2 transition-all duration-200 ease-out">
        <div class="flex items-start justify-between gap-4 px-6 py-5 border-b border-th-border bg-th-surface-alt/60">
          <div>
            <p class="inline-flex items-center gap-1.5 text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink mb-1">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path stroke-linecap="round" stroke-linejoin="round" d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
              <span>Dokumen Resmi <?= e(strtoupper((string)$site['editionLabel'])) ?></span>
            </p>
            <h2 id="juknis-home-popup-title" class="font-heading font-extrabold text-lg sm:text-xl text-th-ink">
              Download Petunjuk Teknis (Juknis) Lomba
            </h2>
            <p class="text-xs text-th-ink-muted mt-1 leading-relaxed">
              Pilih cabang lomba di bawah ini untuk mengunduh file PDF Juknis resmi atau membuka halaman detail perlombaan.
            </p>
          </div>
          <button type="button" data-close-juknis-popup aria-label="Tutup popup Juknis" class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-th-ink-muted hover:text-th-ink transition-colors shrink-0">
            ✕
          </button>
        </div>

        <div class="p-5 sm:p-6 overflow-y-auto space-y-3">
          <?php foreach ($readyJuknisEvents as $idx => $ev): ?>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 p-4 rounded-xl bg-th-surface-alt/70 border border-th-border hover:border-brand-mint/50 transition-colors">
              <div class="min-w-0">
                <p class="text-[11px] font-heading font-bold text-th-accent-ink tabular-nums">
                  <?= e(str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT)) ?> · <?= e($ev['level']) ?> · <?= e($ev['format']) ?>
                </p>
                <h3 class="font-heading font-bold text-sm sm:text-base text-th-ink mt-0.5"><?= e($ev['title']) ?></h3>
                <p class="text-xs text-th-ink-muted mt-0.5 tabular-nums">Pelaksanaan: <?= e($ev['schedule']['competitionDate']) ?></p>
              </div>
              <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0 w-full sm:w-auto">
                <a href="<?= e(app_url($ev['routePath'])) ?>" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-xs font-heading font-bold text-th-ink transition-colors whitespace-nowrap">
                  <span>Detail</span>
                </a>
                <a href="<?= e(resolve_media_url((string)$ev['juknis']['pdfUrl'])) ?>" download="<?= e($ev['juknis']['pdfFileName'] ?? ('Juknis-' . $ev['slug'] . '.pdf')) ?>" target="_blank" rel="noopener noreferrer" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-xs transition-colors whitespace-nowrap shadow-sm shadow-brand-mint/20">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4m4-5 5 5 5-5m-5 5V3"/></svg>
                  <span>Download PDF</span>
                </a>
              </div>
            </div>
          <?php endforeach; ?>

          <?php foreach ($pendingJuknisEvents as $ev): ?>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl bg-th-surface-alt/40 border border-th-border">
              <div class="min-w-0">
                <p class="text-[11px] font-heading font-bold text-th-ink-muted">
                  PDF Juknis Segera Rilis · <?= e($ev['level']) ?>
                </p>
                <h3 class="font-heading font-bold text-sm text-th-ink mt-0.5"><?= e($ev['title']) ?></h3>
              </div>
              <a href="<?= e(app_url($ev['routePath'])) ?>" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-xs font-heading font-bold text-th-ink-muted hover:text-th-accent-ink transition-colors whitespace-nowrap shrink-0">
                <span>Buka Portal</span>
              </a>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="flex items-center justify-between gap-4 px-6 py-4 border-t border-th-border bg-th-surface-alt/40">
          <p class="text-[11px] text-th-ink-muted"><?= count($readyJuknisEvents) ?> dokumen Juknis PDF resmi siap diunduh.</p>
          <button type="button" data-close-juknis-popup class="px-5 py-2 rounded-full bg-th-surface hover:bg-th-hover border border-th-border text-xs font-heading font-bold text-th-ink transition-colors">
            Tutup
          </button>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <script>
      (function () {
        var THEME_KEY = 'milad31_theme';
        var mql = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

        function getMode() {
          try {
            var s = localStorage.getItem(THEME_KEY);
            if (s === 'light' || s === 'dark' || s === 'auto') return s;
          } catch (e) {}
          return 'auto';
        }

        function applyTheme(mode) {
          var isDark = mode === 'dark' || (mode === 'auto' && mql && mql.matches);
          document.documentElement.classList.toggle('dark', isDark);
          document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
          document.querySelectorAll('[data-theme-mode]').forEach(function (btn) {
            var active = btn.getAttribute('data-theme-mode') === mode;
            var padClass = btn.closest('#mobile-nav-drawer') ? 'px-2.5 py-1.5' : 'px-2 py-1.5';
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            btn.className = 'inline-flex items-center justify-center gap-1.5 ' + padClass + ' rounded-full font-heading font-bold text-[11px] whitespace-nowrap shrink-0 transition-colors ' +
              (active ? 'bg-brand-mint text-brand-darker shadow-sm' : 'text-th-ink-muted hover:text-th-ink');
          });
        }

        function setMode(mode) {
          try {
            localStorage.setItem(THEME_KEY, mode);
          } catch (e) {}
          applyTheme(mode);
        }

        document.addEventListener('DOMContentLoaded', function () {
          applyTheme(getMode());

          document.querySelectorAll('[data-theme-mode]').forEach(function (btn) {
            btn.addEventListener('click', function () {
              setMode(btn.getAttribute('data-theme-mode') || 'auto');
            });
          });

          if (mql && mql.addEventListener) {
            mql.addEventListener('change', function () {
              if (getMode() === 'auto') applyTheme('auto');
            });
          }

          window.addEventListener('storage', function (e) {
            if (e.key === THEME_KEY) applyTheme(getMode());
          });

          // Toggle eye button support across all password inputs (single global binding)
          if (!window.__kbPasswordToggleBound) {
            window.__kbPasswordToggleBound = true;
            document.addEventListener('click', function (ev) {
              var toggleBtn = ev.target && ev.target.closest ? ev.target.closest('[data-toggle-password]') : null;
              if (!toggleBtn) return;
              ev.preventDefault();
              var targetId = toggleBtn.getAttribute('data-toggle-password');
              var inp = targetId ? document.getElementById(targetId) : null;
              if (!inp) return;
              var show = inp.type === 'password';
              inp.type = show ? 'text' : 'password';
              toggleBtn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Lihat password');
              toggleBtn.setAttribute('title', show ? 'Sembunyikan password' : 'Lihat password');
              var eyeShow = toggleBtn.querySelector('[data-eye-show]');
              var eyeHide = toggleBtn.querySelector('[data-eye-hide]');
              if (eyeShow) eyeShow.classList.toggle('hidden', show);
              if (eyeHide) eyeHide.classList.toggle('hidden', !show);
            });
          }

          var btn = document.getElementById('mobile-menu-toggle');
          var drawer = document.getElementById('mobile-nav-drawer');
          function closeMobileDrawer() {
            if (drawer && btn) {
              drawer.classList.add('hidden');
              drawer.classList.remove('ux-fade-slide');
              btn.setAttribute('aria-expanded', 'false');
            }
          }
          if (btn && drawer) {
            btn.addEventListener('click', function () {
              var isOpen = !drawer.classList.contains('hidden');
              if (isOpen) {
                closeMobileDrawer();
              } else {
                drawer.classList.remove('hidden');
                drawer.classList.remove('ux-fade-slide');
                void drawer.offsetWidth;
                drawer.classList.add('ux-fade-slide');
                btn.setAttribute('aria-expanded', 'true');
              }
            });
            drawer.querySelectorAll('a').forEach(function (link) {
              link.addEventListener('click', closeMobileDrawer);
            });
          }

          var modal = document.getElementById('juknis-home-popup');
          var card = document.getElementById('juknis-home-popup-card');
          var popupTimer = null;
          if (modal && card) {
            function openJuknisPopup() {
              if (popupTimer) { clearTimeout(popupTimer); popupTimer = null; }
              closeMobileDrawer();
              modal.classList.remove('hidden');
              requestAnimationFrame(function () {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                card.classList.remove('opacity-0', 'scale-95', 'translate-y-2');
                card.classList.add('opacity-100', 'scale-100', 'translate-y-0');
              });
            }
            function closeJuknisPopup() {
              modal.classList.remove('opacity-100');
              modal.classList.add('opacity-0');
              card.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
              card.classList.add('opacity-0', 'scale-95', 'translate-y-2');
              if (popupTimer) clearTimeout(popupTimer);
              popupTimer = setTimeout(function () {
                modal.classList.add('hidden');
              }, 190);
            }
            document.querySelectorAll('[data-open-juknis-popup]').forEach(function (trigger) {
              trigger.addEventListener('click', openJuknisPopup);
            });
            document.querySelectorAll('[data-close-juknis-popup]').forEach(function (closer) {
              closer.addEventListener('click', closeJuknisPopup);
            });
            modal.addEventListener('click', closeJuknisPopup);
            card.addEventListener('click', function (e) { e.stopPropagation(); });
            window.addEventListener('keydown', function (e) {
              if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeJuknisPopup();
              }
            });
          }

          // Smooth Scroll Reveal (ringan, hemat resource & patuh prefers-reduced-motion)
          var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
          var revealEls = Array.prototype.slice.call(document.querySelectorAll('[data-reveal]'));
          if (revealEls.length > 0) {
            if (reduceMotion || !('IntersectionObserver' in window)) {
              revealEls.forEach(function (el) { el.setAttribute('data-reveal', 'visible'); });
            } else {
              var vh = window.innerHeight || 800;
              var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                  if (!entry.isIntersecting) return;
                  var el = entry.target;
                  var delay = parseInt(el.getAttribute('data-reveal-delay') || '0', 10);
                  if (delay > 0) {
                    setTimeout(function () { el.setAttribute('data-reveal', 'visible'); }, delay);
                  } else {
                    el.setAttribute('data-reveal', 'visible');
                  }
                  observer.unobserve(el);
                });
              }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

              revealEls.forEach(function (el) {
                var rect = el.getBoundingClientRect();
                if (rect.top < vh * 0.92) {
                  var d = parseInt(el.getAttribute('data-reveal-delay') || '0', 10);
                  el.setAttribute('data-reveal', 'pending');
                  requestAnimationFrame(function () {
                    setTimeout(function () { el.setAttribute('data-reveal', 'visible'); }, d);
                  });
                } else {
                  el.setAttribute('data-reveal', 'pending');
                  observer.observe(el);
                }
              });
            }
          }

          // Back-to-top & smooth anchor links
          var backBtn = document.getElementById('btn-back-to-top');
          if (backBtn) {
            var toggleBackBtn = function () {
              var show = (window.scrollY || window.pageYOffset || 0) > 360;
              backBtn.classList.toggle('opacity-0', !show);
              backBtn.classList.toggle('pointer-events-none', !show);
              backBtn.classList.toggle('translate-y-3', !show);
              backBtn.classList.toggle('opacity-100', show);
              backBtn.classList.toggle('translate-y-0', show);
            };
            window.addEventListener('scroll', toggleBackBtn, { passive: true });
            toggleBackBtn();
            backBtn.addEventListener('click', function () {
              window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
            });
          }

          document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
              var id = anchor.getAttribute('href');
              if (!id || id === '#') return;
              var target = document.getElementById(id.slice(1));
              if (!target) return;
              e.preventDefault();
              closeMobileDrawer();
              target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            });
          });
        });
      })();
    </script>
  </body>
</html>
