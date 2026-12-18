          </div>
        </div>
      </main>

      <footer class="app-footer">
        <strong>&copy; 2026 &mdash; HMI Komisariat Dakwah &amp; Saintek.</strong>
      </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="<?php echo BASE; ?>assets/js/adminlte.js"></script>
    <script src="<?php echo BASE; ?>assets/js/mammoth.browser.min.js"></script>
    <script>
      function konversiDocx(box) {
        if (box.dataset.loaded === '1') return;
        box.dataset.loaded = '1';
        var pengaman = setTimeout(function () {
          if (!box.querySelector('.docx-preview')) {
            box.innerHTML = '<p class="text-body-secondary">Pratinjau belum siap. Silakan klik <strong>Buka</strong> atau <strong>Unduh</strong>.</p>';
          }
        }, 8000);
        (async function () {
          try {
            var res = await fetch(box.dataset.docxSrc);
            var buf = await res.arrayBuffer();
            var out = await mammoth.convertToHtml({ arrayBuffer: buf });
            var html = out.value || '<p>Dokumen tidak berisi teks.</p>';
            var doc = new DOMParser().parseFromString('<div>' + html + '</div>', 'text/html');
            doc.querySelectorAll('[style]').forEach(function (el) { el.removeAttribute('style'); });
            doc.querySelectorAll('[class]').forEach(function (el) { el.removeAttribute('class'); });
            doc.querySelectorAll('img').forEach(function (img) { img.removeAttribute('width'); img.removeAttribute('height'); });
            clearTimeout(pengaman);
            box.innerHTML = '<div class="docx-preview">' + doc.body.innerHTML + '</div>';
          } catch (err) {
            clearTimeout(pengaman);
            box.dataset.loaded = '';
            box.innerHTML = '<p class="text-body-secondary">Gagal memuat pratinjau. Silakan klik <strong>Buka</strong> atau <strong>Unduh</strong>.</p>';
          }
        })();
      }

      document.addEventListener('click', function (e) {
        var fotoPemicu = e.target.closest('[data-foto-panel]');
        if (fotoPemicu) {
          e.preventDefault();
          document.querySelectorAll('.preview-panel.samping.open').forEach(function (p) { p.classList.remove('open'); });
          var fp = document.getElementById(fotoPemicu.getAttribute('data-foto-panel'));
          if (fp) fp.classList.add('open');
          return;
        }
        var tutupFoto = e.target.closest('[data-tutup-foto]');
        if (tutupFoto) {
          var fp2 = tutupFoto.closest('.preview-panel');
          if (fp2) fp2.classList.remove('open');
          return;
        }
        var pemicu = e.target.closest('[data-preview]');
        if (pemicu) {
          e.preventDefault();
          var panel = document.getElementById(pemicu.getAttribute('data-preview'));
          document.querySelectorAll('.preview-panel.open').forEach(function (p) { p.classList.remove('open'); });
          if (panel) {
            panel.classList.add('open');
            var baris = pemicu.closest('tr');
            if (baris) {
              var baru = document.createElement('tr');
              baru.className = 'preview-row';
              var sel = document.createElement('td');
              sel.colSpan = baris.cells.length || 1;
              baru.appendChild(sel);
              sel.appendChild(panel);
              baris.after(baru);
            } else {
              var wadah = document.querySelector('.app-content .container-fluid');
              if (wadah) wadah.appendChild(panel);
            }
            var box = panel.querySelector('.mammoth-docx');
            if (box) konversiDocx(box);
          }
          return;
        }
        var tombolTutup = e.target.closest('[data-tutup-panel]');
        if (tombolTutup) {
          var panel2 = tombolTutup.closest('.preview-panel');
          if (panel2) panel2.classList.remove('open');
          window.hmiScrollLock = false;
        }
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          document.querySelectorAll('.preview-panel.open').forEach(function (p) { p.classList.remove('open'); });
          window.hmiScrollLock = false;
        }
      });

      // Pindahkan panel ke area khusus di bawah konten agar tidak menimpa
      (function () {
        var host = document.querySelector('.app-content .container-fluid');
        if (!host) return;
        document.querySelectorAll('.preview-panel:not(.samping)').forEach(function (p) {
          p.classList.add('inline');
          host.appendChild(p);
        });
      })();
    </script>
    <script>
      (function () {
        const KEY = 'hmi-scroll-position';
        const TARGETS = ['window', 'aside', '.app-sidebar', '.sidebar-wrapper', '.sidebar', '.os-content', 'main', '.app-main', 'html', 'body'];

        function ambil() {
          const out = {};
          TARGETS.forEach(function (sel) {
            if (sel === 'window') out[sel] = window.scrollY;
            else {
              const el = document.querySelector(sel);
              if (el) out[sel] = el.scrollTop;
            }
          });
          return out;
        }
        function simpan() {
          try { sessionStorage.setItem(KEY, JSON.stringify(ambil())); } catch (e) {}
        }
        function pulihkan() {
          if (window.hmiScrollLock) return;
          let data;
          try { data = JSON.parse(sessionStorage.getItem(KEY) || '{}'); } catch (e) { return; }
          TARGETS.forEach(function (sel) {
            if (typeof data[sel] !== 'number') return;
            if (sel === 'window') window.scrollTo(0, data[sel]);
            else {
              const el = document.querySelector(sel);
              if (el) el.scrollTop = data[sel];
            }
          });
        }

        if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
        window.addEventListener('beforeunload', simpan);
        document.addEventListener('click', function (e) {
          const a = e.target.closest('a[href]');
          if (a && a.target !== '_blank' && (a.getAttribute('href') || '').charAt(0) !== '#') simpan();
        }, true);
        // Simpan posisi juga saat pengguna menggulir (termasuk sidebar mobile)
        document.addEventListener('scroll', simpan, true);
        window.addEventListener('scroll', simpan, true);

        function jadwalkanPulihkan() {
          pulihkan();
          [100, 300, 600, 1000].forEach(function (t) { setTimeout(pulihkan, t); });
        }
        if (document.readyState === 'loading') {
          window.addEventListener('DOMContentLoaded', jadwalkanPulihkan);
        } else {
          jadwalkanPulihkan();
        }
        window.addEventListener('load', jadwalkanPulihkan);
      })();
    </script>

    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = { scrollbarTheme: 'os-theme-light', scrollbarAutoHide: 'leave', scrollbarClickScroll: true };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;
        if (sidebarWrapper && globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && !isMobile) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: { theme: Default.scrollbarTheme, autoHide: Default.scrollbarAutoHide, clickScroll: Default.scrollbarClickScroll },
          });
        }
      });
    </script>
  </body>
</html>
