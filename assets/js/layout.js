/**
 * MIWAKO & MIWAKO A+ VIETNAM — SHARED HEADER & FOOTER LAYOUT
 * Architecture: Floating Glass Island Header with Visual Product Flyout & Knowledge Hub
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
    const isMiwako = path.includes('/miwako/') && !path.includes('/miwako-a-plus/');
    const isMiwakoAPlus = path.includes('/miwako-a-plus/');
    const isProductGroup = isMiwako || isMiwakoAPlus;

    const isStory = path.includes('/cau-chuyen-thuong-hieu/');
    const isCert = path.includes('/chung-nhan/');
    const isGlossary = path.includes('/thuat-ngu/');
    const isKnowledgeGroup = isStory || isCert || isGlossary;

    const isNutrition = path.includes('/dinh-duong/');

    headerPlaceholder.innerHTML = `
      <header class="site-header" id="site-header">
        <div class="site-header__shell">
          <div class="site-header__inner">
            <!-- 1. Brand Logo (Original Asset Only) -->
            <a href="${prefix}index.html" class="site-logo" aria-label="Trang chủ Miwako Việt Nam">
              <img src="${prefix}assets/images/logos/logo-miwako.webp" alt="MIWAKO" width="156" height="40" fetchpriority="high" decoding="async">
            </a>

            <!-- 2. Desktop Compact Center Navigation -->
            <nav class="site-nav" id="site-nav" aria-label="Điều hướng chính">
              <a href="${prefix}index.html" class="site-nav__link ${isHome ? 'is-active' : ''}">Trang chủ</a>

              <!-- Dropdown 1: Sản phẩm (Visual Studio Switcher) -->
              <div class="nav-dropdown" data-nav-dropdown>
                <button type="button" class="site-nav__link site-nav__trigger ${isProductGroup ? 'is-active' : ''}" aria-expanded="false" data-nav-trigger>
                  <span>Sản phẩm</span>
                  <svg class="nav-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 12 15 18 9"></polyline>
                  </svg>
                </button>
                <div class="nav-dropdown__panel nav-dropdown__panel--products" data-nav-panel>
                  <div class="nav-product-grid">
                    <a href="${prefix}miwako/index.html" class="nav-product-card nav-product-card--sky ${isMiwako ? 'is-current' : ''}">
                      <div class="nav-product-card__thumb">
                        <img src="${prefix}assets/images/products/miwako.webp" alt="Lon Miwako" width="92" height="96" loading="lazy">
                      </div>
                      <div class="nav-product-card__info">
                        <span class="nav-product-card__badge">Từ 12 tháng &amp; Gia đình</span>
                        <strong>Thực phẩm bổ sung Miwako</strong>
                        <p>Dinh dưỡng hạt hữu cơ nảy mầm giàu GABA thanh mát hàng ngày</p>
                      </div>
                    </a>

                    <a href="${prefix}miwako-a-plus/index.html" class="nav-product-card nav-product-card--sunny ${isMiwakoAPlus ? 'is-current' : ''}">
                      <div class="nav-product-card__thumb">
                        <img src="${prefix}assets/images/products/miwako-a-plus.webp" alt="Lon Miwako A+" width="92" height="96" loading="lazy">
                      </div>
                      <div class="nav-product-card__info">
                        <span class="nav-product-card__badge nav-product-card__badge--sunny">Chuyên biệt 1 – 6 tuổi</span>
                        <strong>Thực phẩm bổ sung Miwako A+</strong>
                        <p>Tăng cường 22 Vitamin &amp; Khoáng chất, Choline, Selen &amp; chất xơ FOS</p>
                      </div>
                    </a>
                  </div>
                  <div class="nav-dropdown__footer">
                    <span>Tiêu chuẩn 100% Thuận thực vật • 6 Không an toàn</span>
                    <a href="${prefix}cau-chuyen-thuong-hieu/index.html">Khám phá Nghệ thuật Hạt Hữu Cơ →</a>
                  </div>
                </div>
              </div>

              <!-- Direct Link: Hạt Hữu Cơ -->
              <a href="${prefix}cau-chuyen-thuong-hieu/index.html" class="site-nav__link ${isStory ? 'is-active' : ''}">Hạt hữu cơ</a>

              <!-- Dropdown 2: Cẩm nang & Chứng nhận -->
              <div class="nav-dropdown" data-nav-dropdown>
                <button type="button" class="site-nav__link site-nav__trigger ${isCert || isGlossary ? 'is-active' : ''}" aria-expanded="false" data-nav-trigger>
                  <span>Chứng nhận &amp; Thuật ngữ</span>
                  <svg class="nav-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 12 15 18 9"></polyline>
                  </svg>
                </button>
                <div class="nav-dropdown__panel nav-dropdown__panel--links" data-nav-panel>
                  <a href="${prefix}chung-nhan/index.html" class="nav-menu-item ${isCert ? 'is-current' : ''}">
                    <span class="nav-menu-item__dot nav-menu-item__dot--green"></span>
                    <div>
                      <strong>Chứng nhận &amp; 6 Biểu tượng</strong>
                      <p>Giải mã USDA Organic, GMP, Super Health Brand &amp; chuẩn 6 Không</p>
                    </div>
                  </a>
                  <a href="${prefix}thuat-ngu/index.html" class="nav-menu-item ${isGlossary ? 'is-current' : ''}">
                    <span class="nav-menu-item__dot nav-menu-item__dot--sky"></span>
                    <div>
                      <strong>Từ điển Thuật ngữ Dinh dưỡng</strong>
                      <p>Tra cứu khoa học về GABA, Choline, FOS, CMPA, Lactose &amp; G6PD</p>
                    </div>
                  </a>
                  <a href="${prefix}dat-lich/index.html" class="nav-menu-item">
                    <span class="nav-menu-item__dot nav-menu-item__dot--sunny"></span>
                    <div>
                      <strong>Hồ sơ Công bố &amp; Xác thực</strong>
                      <p>Tra cứu bản tự công bố PDF chính thức và nhận diện hàng chính hãng</p>
                    </div>
                  </a>
                </div>
              </div>

              <!-- Direct Link: Bài viết Dinh dưỡng -->
              <a href="${prefix}dinh-duong/index.html" class="site-nav__link ${isNutrition ? 'is-active' : ''}">Góc dinh dưỡng</a>
            </nav>

            <!-- 3. Right Action Pill + Mobile Trigger -->
            <div class="site-header__actions">
              <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="header-cta-pill">
                <span>Tư vấn Online</span>
                <span class="header-cta-pill__icon" aria-hidden="true">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="7" y1="17" x2="17" y2="7"></line>
                    <polyline points="7 7 17 7 17 17"></polyline>
                  </svg>
                </span>
              </a>

              <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Mở menu điều hướng" aria-expanded="false">
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
              </button>
            </div>
          </div>

          <!-- 4. Mobile Structured Drawer -->
          <div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
            <div class="mobile-drawer__products">
              <a href="${prefix}miwako/index.html" class="mobile-product-pill mobile-product-pill--sky">
                <img src="${prefix}assets/images/products/miwako.webp" alt="Miwako" width="52" height="56" loading="lazy">
                <div>
                  <strong>Miwako</strong>
                  <span>Từ 12 tháng &amp; Gia đình</span>
                </div>
              </a>
              <a href="${prefix}miwako-a-plus/index.html" class="mobile-product-pill mobile-product-pill--sunny">
                <img src="${prefix}assets/images/products/miwako-a-plus.webp" alt="Miwako A+" width="52" height="56" loading="lazy">
                <div>
                  <strong>Miwako A+</strong>
                  <span>Chuyên biệt 1 – 6 tuổi</span>
                </div>
              </a>
            </div>

            <div class="mobile-drawer__links">
              <a href="${prefix}index.html" class="mobile-drawer__link ${isHome ? 'is-active' : ''}">Trang chủ</a>
              <a href="${prefix}cau-chuyen-thuong-hieu/index.html" class="mobile-drawer__link ${isStory ? 'is-active' : ''}">Nghệ thuật Hạt Hữu Cơ</a>
              <a href="${prefix}chung-nhan/index.html" class="mobile-drawer__link ${isCert ? 'is-active' : ''}">Giải mã Chứng nhận &amp; 6 Biểu tượng</a>
              <a href="${prefix}thuat-ngu/index.html" class="mobile-drawer__link ${isGlossary ? 'is-active' : ''}">Từ điển Thuật ngữ Dinh dưỡng</a>
              <a href="${prefix}dinh-duong/index.html" class="mobile-drawer__link ${isNutrition ? 'is-active' : ''}">Chuyên mục Bài viết Dinh dưỡng</a>
              <a href="${prefix}dat-lich/index.html" class="mobile-drawer__link">Hồ sơ Công bố &amp; Nhận bản tin Email</a>
            </div>

            <div class="mobile-drawer__footer">
              <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="btn btn--sunny" style="width:100%;">
                <span>Tư vấn Online trực tiếp (Zalo)</span>
                <span class="btn__icon-circle" aria-hidden="true">↗</span>
              </a>
            </div>
          </div>
        </div>
      </header>
    `;

    const headerEl = document.getElementById('site-header');
    const toggleBtn = document.getElementById('nav-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');
    const dropdowns = headerPlaceholder.querySelectorAll('[data-nav-dropdown]');

    window.addEventListener('scroll', function () {
      if (window.scrollY > 16) {
        headerEl.classList.add('is-scrolled');
      } else {
        headerEl.classList.remove('is-scrolled');
      }
    }, { passive: true });

    // Interactive Desktop Dropdowns (Hover + Click + Outside Dismiss + Escape)
    dropdowns.forEach(function (dd) {
      const trigger = dd.querySelector('[data-nav-trigger]');
      if (!trigger) return;

      trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        const isOpen = dd.classList.contains('is-open');
        dropdowns.forEach(function (other) {
          other.classList.remove('is-open');
          const t = other.querySelector('[data-nav-trigger]');
          if (t) t.setAttribute('aria-expanded', 'false');
        });
        if (!isOpen) {
          dd.classList.add('is-open');
          trigger.setAttribute('aria-expanded', 'true');
        }
      });
    });

    document.addEventListener('click', function (e) {
      if (!headerPlaceholder.contains(e.target)) {
        dropdowns.forEach(function (dd) {
          dd.classList.remove('is-open');
          const t = dd.querySelector('[data-nav-trigger]');
          if (t) t.setAttribute('aria-expanded', 'false');
        });
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        dropdowns.forEach(function (dd) {
          dd.classList.remove('is-open');
          const t = dd.querySelector('[data-nav-trigger]');
          if (t) t.setAttribute('aria-expanded', 'false');
        });
        if (mobileDrawer && mobileDrawer.classList.contains('is-open')) {
          mobileDrawer.classList.remove('is-open');
          toggleBtn.classList.remove('is-active');
          toggleBtn.setAttribute('aria-expanded', 'false');
        }
      }
    });

    if (toggleBtn && mobileDrawer) {
      toggleBtn.addEventListener('click', function () {
        const expanded = mobileDrawer.classList.toggle('is-open');
        toggleBtn.classList.toggle('is-active', expanded);
        toggleBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        mobileDrawer.setAttribute('aria-hidden', expanded ? 'false' : 'true');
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
                <img src="${prefix}assets/images/logos/logo-miwako-light.webp" alt="MIWAKO" width="160" height="42" loading="lazy" decoding="async">
              </a>
              <p>
                Chuyên trang thông tin chính thức về dinh dưỡng thực vật hữu cơ từ hạt nảy mầm Miwako &amp; Miwako A+, đồng hành chia sẻ kiến thức nuôi dưỡng con yêu khỏe mạnh tự nhiên.
              </p>
              <div style="display:flex; gap:12px; margin-top:20px; align-items:center;">
                <a href="${prefix}chung-nhan/index.html#usda-organic" aria-label="Chứng nhận USDA Organic">
                  <img src="${prefix}assets/images/badges/badge-usda-organic.webp" alt="USDA Organic" width="42" height="42" loading="lazy" style="background:#fff; border-radius:50%; padding:3px;">
                </a>
                <a href="${prefix}chung-nhan/index.html#gmp-certified" aria-label="Chứng nhận GMP">
                  <img src="${prefix}assets/images/badges/badge-gmp-certified.webp" alt="GMP Certified" width="42" height="42" loading="lazy" style="background:#fff; border-radius:50%; padding:3px;">
                </a>
                <a href="${prefix}chung-nhan/index.html#super-health-brand" aria-label="Giải thưởng Asia Pacific Super Health Brand">
                  <img src="${prefix}assets/images/badges/badge-health-brand.webp" alt="Super Health Brand" width="42" height="42" loading="lazy" style="background:#fff; border-radius:50%; padding:3px;">
                </a>
              </div>
            </div>

            <div>
              <h3 class="site-footer__title">Dòng sản phẩm</h3>
              <div class="site-footer__links">
                <a href="${prefix}miwako/index.html">Thực phẩm bổ sung Miwako</a>
                <a href="${prefix}miwako-a-plus/index.html">Thực phẩm bổ sung Miwako A+</a>
                <a href="${prefix}cau-chuyen-thuong-hieu/index.html">Nghệ thuật hạt mầm hữu cơ</a>
                <a href="${prefix}index.html#lookbook">Thư viện hình ảnh Mẹ &amp; Bé</a>
              </div>
            </div>

            <div>
              <h3 class="site-footer__title">Cẩm nang khoa học</h3>
              <div class="site-footer__links">
                <a href="${prefix}chung-nhan/index.html">Giải mã Chứng nhận &amp; Biểu tượng</a>
                <a href="${prefix}thuat-ngu/index.html">Từ điển Thuật ngữ Dinh dưỡng</a>
                <a href="${prefix}dinh-duong/index.html">Chuyên mục Dinh dưỡng &amp; Sức khỏe</a>
                <a href="https://drive.google.com/file/d/1uQc18biNd6Yfw6cq32k9QAtRF247rU5k/view" target="_blank" rel="noopener">Hồ sơ tự công bố (PDF)</a>
              </div>
            </div>

            <div>
              <h3 class="site-footer__title">Đồng hành cùng Cha Mẹ</h3>
              <div class="site-footer__links">
                <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" style="color:var(--color-sunny-yellow); font-weight:800;">Tư vấn Online trực tiếp (Zalo) ↗</a>
                <a href="mailto:hello@miwako.vn">Email: hello@miwako.vn</a>
                <a href="${prefix}dat-lich/index.html">Đăng ký nhận bản tin qua Email</a>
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
