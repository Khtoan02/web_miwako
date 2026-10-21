/**
 * MIWAKO & MIWAKO A+ VIETNAM — SHARED HEADER & FOOTER LAYOUT
 * Visual Art & Soft Gradient Parent Experience (Non-Sales Community & Nutrition Info)
 */

(function () {
  function getRootPrefix() {
    const path = window.location.pathname;
    const subdirs = [
      '/home/',
      '/miwako/',
      '/miwako-a-plus/',
      '/cau-chuyen-thuong-hieu/',
      '/chung-nhan/',
      '/thuat-ngu/',
      '/dinh-duong/',
      '/dat-lich/',
      '/admin/'
    ];
    for (const dir of subdirs) {
      if (path.includes(dir)) {
        return '../';
      }
    }
    return './';
  }

  function renderHeader() {
    const headerPlaceholder = document.getElementById('site-header-mount');
    if (!headerPlaceholder) return;

    const prefix = getRootPrefix();
    const path = window.location.pathname;

    const isHome =
      path === '/' ||
      (path.endsWith('/index.html') &&
        !path.includes('/miwako') &&
        !path.includes('/cau-chuyen') &&
        !path.includes('/chung-nhan') &&
        !path.includes('/thuat-ngu') &&
        !path.includes('/dinh-duong') &&
        !path.includes('/dat-lich')) ||
      path.includes('/home/');
    const isStory = path.includes('/cau-chuyen-thuong-hieu/');
    const isCert = path.includes('/chung-nhan/');
    const isGlossary = path.includes('/thuat-ngu/');
    const isNutrition = path.includes('/dinh-duong/');

    headerPlaceholder.innerHTML = `
      <header class="site-header" id="site-header">
        <div class="container site-header__inner">
          <a href="${prefix}index.html" class="site-logo" aria-label="Trang chủ Miwako Việt Nam">
            <img src="${prefix}assets/images/logos/logo-miwako.webp" alt="MIWAKO" width="168" height="44" fetchpriority="high" decoding="async">
          </a>

          <nav class="site-nav" id="site-nav" aria-label="Điều hướng chính">
            <a href="${prefix}index.html" class="site-nav__link ${isHome ? 'is-active' : ''}">Trang chủ</a>
            <a href="${prefix}miwako/index.html" class="site-nav__link ${path.includes('/miwako/') ? 'is-active' : ''}">Miwako</a>
            <a href="${prefix}miwako-a-plus/index.html" class="site-nav__link ${path.includes('/miwako-a-plus/') ? 'is-active' : ''}">Miwako A+</a>
            <a href="${prefix}cau-chuyen-thuong-hieu/index.html" class="site-nav__link ${isStory ? 'is-active' : ''}">Hạt Hữu Cơ</a>
            <a href="${prefix}chung-nhan/index.html" class="site-nav__link ${isCert ? 'is-active' : ''}">Chứng Nhận</a>
            <a href="${prefix}thuat-ngu/index.html" class="site-nav__link ${isGlossary ? 'is-active' : ''}">Thuật Ngữ</a>
            <a href="${prefix}dinh-duong/index.html" class="site-nav__link ${isNutrition ? 'is-active' : ''}">Bài Viết</a>
          </nav>

          <div class="site-header__actions">
            <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="btn btn--sunny">
              <span>Tư vấn Online</span>
              <span class="btn__icon-circle" aria-hidden="true">↗</span>
            </a>
            <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Mở menu điều hướng" aria-expanded="false">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <line x1="4" y1="7" x2="20" y2="7"></line>
                <line x1="4" y1="12" x2="20" y2="12"></line>
                <line x1="4" y1="17" x2="20" y2="17"></line>
              </svg>
            </button>
          </div>
        </div>
      </header>
    `;

    const headerEl = document.getElementById('site-header');
    const toggleBtn = document.getElementById('nav-toggle');
    const navEl = document.getElementById('site-nav');

    window.addEventListener('scroll', function () {
      if (window.scrollY > 12) {
        headerEl.classList.add('is-scrolled');
      } else {
        headerEl.classList.remove('is-scrolled');
      }
    }, { passive: true });

    if (toggleBtn && navEl) {
      toggleBtn.addEventListener('click', function () {
        const expanded = navEl.classList.toggle('is-open');
        toggleBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      });
    }
  }

  function renderFooter() {
    const footerPlaceholder = document.getElementById('site-footer-mount');
    if (!footerPlaceholder) return;

    const prefix = getRootPrefix();

    footerPlaceholder.innerHTML = `
      <footer class="site-footer">
        <div class="container">
          <div class="site-footer__grid">
            <div class="site-footer__brand">
              <a href="${prefix}index.html" aria-label="Miwako Việt Nam">
                <img src="${prefix}assets/images/logos/logo-miwako-light.webp" alt="MIWAKO" width="168" height="44" loading="lazy" decoding="async">
              </a>
              <p>
                Chuyên trang thông tin chính thức về dinh dưỡng thực vật hữu cơ từ hạt nảy mầm Miwako &amp; Miwako A+, đồng hành chia sẻ kiến thức nuôi dưỡng con yêu khỏe mạnh tự nhiên.
              </p>
              <div style="display:flex; gap:10px; margin-top:18px; align-items:center;">
                <a href="${prefix}chung-nhan/index.html#usda-organic" aria-label="Chứng nhận USDA Organic">
                  <img src="${prefix}assets/images/badges/badge-usda-organic.webp" alt="USDA Organic" width="42" height="42" loading="lazy" style="background:#fff; border-radius:50%; padding:2px;">
                </a>
                <a href="${prefix}chung-nhan/index.html#gmp-certified" aria-label="Chứng nhận GMP">
                  <img src="${prefix}assets/images/badges/badge-gmp-certified.webp" alt="GMP Certified" width="42" height="42" loading="lazy" style="background:#fff; border-radius:50%; padding:2px;">
                </a>
                <a href="${prefix}chung-nhan/index.html#super-health-brand" aria-label="Giải thưởng Asia Pacific Super Health Brand">
                  <img src="${prefix}assets/images/badges/badge-health-brand.webp" alt="Super Health Brand" width="42" height="42" loading="lazy" style="background:#fff; border-radius:50%; padding:2px;">
                </a>
              </div>
            </div>

            <div>
              <h3 class="site-footer__title">Dòng sản phẩm</h3>
              <div class="site-footer__links">
                <a href="${prefix}miwako/index.html">Miwako (Lon 700g &amp; 400g)</a>
                <a href="${prefix}miwako-a-plus/index.html">Miwako A+ (Lon 700g)</a>
                <a href="${prefix}cau-chuyen-thuong-hieu/index.html">Nghệ thuật hạt mầm hữu cơ</a>
                <a href="${prefix}index.html#lookbook">Thư viện ảnh Mẹ &amp; Bé</a>
              </div>
            </div>

            <div>
              <h3 class="site-footer__title">Hiểu Về Sản Phẩm</h3>
              <div class="site-footer__links">
                <a href="${prefix}chung-nhan/index.html">Giải mã Chứng nhận &amp; Biểu tượng</a>
                <a href="${prefix}thuat-ngu/index.html">Từ điển Thuật ngữ Dinh dưỡng</a>
                <a href="${prefix}dinh-duong/index.html">Chuyên mục Dinh dưỡng &amp; Sức khỏe</a>
                <a href="https://drive.google.com/file/d/1uQc18biNd6Yfw6cq32k9QAtRF247rU5k/view" target="_blank" rel="noopener">Hồ sơ công bố chính hãng (PDF)</a>
              </div>
            </div>

            <div>
              <h3 class="site-footer__title">Đồng Hành Cùng Cha Mẹ</h3>
              <div class="site-footer__links">
                <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" style="color:var(--color-sunny-yellow); font-weight:800;">💬 Tư vấn Online (Zalo) ↗</a>
                <a href="mailto:hello@miwako.vn">Email: hello@miwako.vn</a>
                <a href="${prefix}dat-lich/index.html">Nhận cẩm nang qua Email</a>
                <a href="${prefix}admin/index.html">Cổng Quản Trị Nội Dung</a>
              </div>
            </div>
          </div>

          <div class="site-footer__bottom">
            <p>© 2026 MIWAKO Việt Nam. Website cung cấp thông tin khoa học và nhận diện sản phẩm chính hãng, không trực tiếp bán hàng.</p>
            <p>Thực phẩm bổ sung dinh dưỡng từ thực vật hữu cơ. Sản phẩm không phải là thuốc.</p>
          </div>
        </div>
      </footer>
    `;
  }

  document.addEventListener('DOMContentLoaded', function () {
    renderHeader();
    renderFooter();
  });
})();
