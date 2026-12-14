/**
 * MIWAKO & MIWAKO A+ VIETNAM — FRONTEND INTERACTION CONTROLLER
 * Supports:
 * - Scroll Reveal (IntersectionObserver)
 * - Interactive Visual Art Lookbook Filter & Lightbox Modal
 * - Product Studio & Lifestyle Photo Switcher
 * - Nutrition Editorial Cards & Consultation Lead Form
 */

(function () {
  function getPrefix() {
    if (window.MIWAKO_WP_CONFIG && window.MIWAKO_WP_CONFIG.themeUrl) {
      return window.MIWAKO_WP_CONFIG.themeUrl.replace(/\/+$/, '') + '/';
    }
    const path = window.location.pathname;
    const subdirPattern = /\/(home|miwako|miwako-a-plus|cau-chuyen-thuong-hieu|chung-nhan|thuat-ngu|dinh-duong|dat-lich|danh-gia)(\/|$)/;
    if (subdirPattern.test(path)) return '../';
    return './';
  }

  function resolveImagePath(src) {
    if (!src) return '';
    if (src.startsWith('http') || src.startsWith('data:') || src.startsWith('./') || src.startsWith('../')) {
      return src;
    }
    return getPrefix() + src.replace(/^\//, '');
  }

  function initRevealAnimations() {
    const elements = document.querySelectorAll('.reveal');
    if (!elements.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
      elements.forEach((el) => el.classList.add('is-visible'));
      return;
    }

    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1, rootMargin: '0px 0px -32px 0px' }
    );

    elements.forEach((el) => observer.observe(el));
  }

  function initLookbookAndLightbox() {
    // 1. Mobile Gallery Expander for Large Bento Galleries (prevents endless mobile scrolling)
    const allBentoGalleries = document.querySelectorAll('.bento-gallery');
    const MOBILE_INITIAL_LIMIT = 6;

    allBentoGalleries.forEach((gallery) => {
      const items = Array.from(gallery.querySelectorAll('.bento-item'));
      if (items.length <= MOBILE_INITIAL_LIMIT) return;

      let isExpanded = false;
      const toggleWrap = document.createElement('div');
      toggleWrap.className = 'bento-mobile-more-wrap';
      const toggleBtn = document.createElement('button');
      toggleBtn.type = 'button';
      toggleBtn.className = 'btn btn--outline bento-mobile-more-btn';
      toggleWrap.appendChild(toggleBtn);
      gallery.parentNode.insertBefore(toggleWrap, gallery.nextSibling);

      function syncGalleryMobileLimit() {
        const isMobile = window.innerWidth <= 768;
        const activeFilterBtn = document.querySelector('[data-lookbook-filter].is-active');
        const activeCat = activeFilterBtn ? activeFilterBtn.getAttribute('data-lookbook-filter') : 'all';

        const matchingItems = items.filter((item) => {
          const itemCat = item.getAttribute('data-lookbook-cat');
          return !itemCat || activeCat === 'all' || itemCat === activeCat;
        });

        items.forEach((item) => {
          item.style.display = 'none';
        });

        if (!isMobile || isExpanded || matchingItems.length <= MOBILE_INITIAL_LIMIT) {
          matchingItems.forEach((item) => {
            item.style.display = '';
          });
          if (!isMobile || matchingItems.length <= MOBILE_INITIAL_LIMIT) {
            toggleWrap.style.display = 'none';
          } else {
            toggleWrap.style.display = 'flex';
            toggleBtn.innerHTML = '<span>Thu gọn thư viện ảnh ↑</span>';
          }
        } else {
          matchingItems.slice(0, MOBILE_INITIAL_LIMIT).forEach((item) => {
            item.style.display = '';
          });
          toggleWrap.style.display = 'flex';
          toggleBtn.innerHTML = `<span>Xem trọn bộ ${matchingItems.length} hình ảnh (+${matchingItems.length - MOBILE_INITIAL_LIMIT}) ↓</span>`;
        }
      }

      toggleBtn.addEventListener('click', function () {
        isExpanded = !isExpanded;
        syncGalleryMobileLimit();
      });

      gallery._syncMobileLimit = function (resetCollapse) {
        if (resetCollapse) isExpanded = false;
        syncGalleryMobileLimit();
      };

      syncGalleryMobileLimit();
      window.addEventListener('resize', function () {
        syncGalleryMobileLimit();
      }, { passive: true });
    });

    // 2. Category Filter for Bento Lookbook Gallery
    const filterButtons = document.querySelectorAll('[data-lookbook-filter]');
    const bentoItems = document.querySelectorAll('[data-lookbook-cat]');

    if (filterButtons.length && bentoItems.length) {
      filterButtons.forEach((btn) => {
        btn.addEventListener('click', function () {
          const cat = btn.getAttribute('data-lookbook-filter');
          filterButtons.forEach((b) => b.classList.remove('is-active'));
          btn.classList.add('is-active');

          const parentGallery = bentoItems[0].closest('.bento-gallery');
          if (parentGallery && typeof parentGallery._syncMobileLimit === 'function') {
            parentGallery._syncMobileLimit(true);
          } else {
            bentoItems.forEach((item) => {
              const itemCat = item.getAttribute('data-lookbook-cat');
              if (cat === 'all' || itemCat === cat) {
                item.style.display = '';
              } else {
                item.style.display = 'none';
              }
            });
          }
        });
      });
    }

    // 2. Lightbox Modal for Clicking Visual Art Photos
    const lightboxTriggers = document.querySelectorAll('[data-lightbox-src]');
    if (!lightboxTriggers.length) return;

    let modal = document.getElementById('miwako-lightbox-modal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'miwako-lightbox-modal';
      modal.className = 'lightbox-modal';
      modal.setAttribute('role', 'dialog');
      modal.setAttribute('aria-modal', 'true');
      modal.innerHTML = `
        <div class="lightbox-modal__card">
          <img id="miwako-lightbox-img" src="" alt="">
          <div class="lightbox-modal__caption">
            <div>
              <span id="miwako-lightbox-tag" class="eyebrow eyebrow--sky" style="margin-bottom:4px;">Khoảnh khắc Miwako</span>
              <h3 id="miwako-lightbox-title" style="font-size:1.15rem;"></h3>
            </div>
            <button type="button" class="lightbox-modal__close" id="miwako-lightbox-close" aria-label="Đóng ảnh">✕</button>
          </div>
        </div>
      `;
      document.body.appendChild(modal);

      modal.addEventListener('click', function (e) {
        if (e.target === modal || e.target.id === 'miwako-lightbox-close') {
          modal.classList.remove('is-open');
        }
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
          modal.classList.remove('is-open');
        }
      });
    }

    const imgEl = document.getElementById('miwako-lightbox-img');
    const titleEl = document.getElementById('miwako-lightbox-title');
    const tagEl = document.getElementById('miwako-lightbox-tag');

    lightboxTriggers.forEach((trigger) => {
      trigger.addEventListener('click', function () {
        const src = trigger.getAttribute('data-lightbox-src');
        const title = trigger.getAttribute('data-lightbox-title') || 'Không gian dinh dưỡng hữu cơ Miwako';
        const tag = trigger.getAttribute('data-lightbox-tag') || 'Miwako Visual Art';
        if (imgEl && src) {
          imgEl.src = src;
          imgEl.alt = title;
        }
        if (titleEl) titleEl.textContent = title;
        if (tagEl) tagEl.textContent = tag;
        modal.classList.add('is-open');
      });
    });
  }

  function initProductGallerySwitcher() {
    const stages = document.querySelectorAll('[data-product-gallery]');
    stages.forEach((stage) => {
      const mainImg = stage.querySelector('[data-gallery-main]');
      const thumbs = stage.querySelectorAll('[data-gallery-thumb]');
      if (!mainImg || !thumbs.length) return;

      thumbs.forEach((thumb) => {
        thumb.addEventListener('click', function () {
          const newSrc = thumb.getAttribute('data-gallery-thumb');
          const fitMode = thumb.getAttribute('data-gallery-fit') || 'contain';
          if (!newSrc) return;
          thumbs.forEach((t) => t.classList.remove('is-active'));
          thumb.classList.add('is-active');
          mainImg.src = newSrc;
          mainImg.style.objectFit = fitMode;
        });
      });
    });
  }

  function renderEditorialNutritionCards() {
    const homeMount = document.getElementById('home-nutrition-grid');
    const archiveMount = document.getElementById('nutrition-archive-grid');
    const featuredMount = document.getElementById('nutrition-featured-mount');
    if (!homeMount && !archiveMount && !featuredMount) return;
    if (!window.MiwakoDB) return;

    const prefix = getPrefix();
    const posts = window.MiwakoDB.getPublishedPosts();

    function buildCardHTML(post, isCompact) {
      const imgUrl = resolveImagePath(post.image);
      const targetHref = homeMount
        ? `${prefix}dinh-duong/index.html#post-${post.id}`
        : `#post-${post.id}`;

      return `
        <article class="editorial-card reveal is-visible" id="post-${post.id}" data-post-cat="${post.category}">
          <a href="${targetHref}" class="editorial-card__media" data-post-id="${post.id}">
            <img src="${imgUrl}" alt="${post.title}" width="800" height="1200" loading="lazy" decoding="async" style="width:100%; height:auto; display:block; object-fit:contain;">
          </a>
          <div class="editorial-card__body">
            <span class="editorial-card__tag">${post.category}</span>
            <h3 class="editorial-card__title">
              <a href="${targetHref}" data-post-id="${post.id}">${post.title}</a>
            </h3>
            ${isCompact ? '' : `<p class="editorial-card__excerpt">${post.excerpt}</p>`}
            <a href="${targetHref}" class="editorial-card__link" data-post-id="${post.id}" style="margin-top:auto;">
              Xem bài viết <span aria-hidden="true">→</span>
            </a>
          </div>
        </article>
      `;
    }

    if (homeMount) {
      homeMount.innerHTML = posts.slice(0, 3).map((p) => buildCardHTML(p, true)).join('');
    }

    if (featuredMount && posts.length) {
      const featured = posts.find((p) => p.featured) || posts[0];
      const fImg = resolveImagePath(featured.image);
      featuredMount.innerHTML = `
        <div class="art-bezel reveal is-visible" style="margin-bottom:40px;">
          <div class="art-bezel__inner" style="background:rgba(255,255,255,0.88); border-radius:30px; padding:clamp(22px, 3.5vw, 38px); box-shadow:var(--shadow-card);">
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(290px, 1fr)); gap:clamp(24px, 3.5vw, 44px); align-items:center;">
              <a href="#post-${featured.id}" data-post-id="${featured.id}" style="border-radius:24px; overflow:hidden; display:block;">
                <img src="${fImg}" alt="${featured.title}" width="800" height="1200" decoding="async" style="width:100%; height:auto; display:block; object-fit:contain;">
              </a>
              <div>
                <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px; margin-bottom:12px;">
                  <span class="eyebrow eyebrow--yellow" style="margin-bottom:0;">★ BÀI VIẾT TÂM ĐIỂM</span>
                  <span class="eyebrow eyebrow--green" style="margin-bottom:0;">${featured.category}</span>
                </div>
                <h2 style="font-size:clamp(1.45rem, 1.2rem + 1vw, 2.05rem); margin-bottom:12px;">
                  <a href="#post-${featured.id}" data-post-id="${featured.id}">${featured.title}</a>
                </h2>
                <p style="color:var(--color-text-secondary); margin-bottom:18px; line-height:1.68;">
                  ${featured.excerpt}
                </p>
                <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px;">
                  <span class="caption" style="color:var(--color-text-muted);">${featured.author} • ${featured.readTime}</span>
                  <button type="button" class="btn btn--primary" data-post-id="${featured.id}">
                    <span>Đọc bài viết tâm điểm</span>
                    <span class="btn__icon-circle" aria-hidden="true">→</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    if (archiveMount) {
      let activeCat = 'all';
      let searchQuery = '';

      function renderFilteredArchive() {
        const q = searchQuery.trim().toLowerCase();
        const filtered = posts.filter((p) => {
          const matchCat = activeCat === 'all' || p.category === activeCat;
          const matchQ =
            !q ||
            p.title.toLowerCase().includes(q) ||
            p.excerpt.toLowerCase().includes(q) ||
            p.category.toLowerCase().includes(q);
          return matchCat && matchQ;
        });

        if (!filtered.length) {
          archiveMount.innerHTML = `
            <div style="grid-column:1/-1; text-align:center; padding:48px 24px; background:rgba(255,255,255,0.8); border-radius:28px;">
              <h3>Không tìm thấy bài viết phù hợp</h3>
              <p style="color:var(--color-text-secondary); margin-top:6px;">Ba/Mẹ hãy thử từ khóa khác hoặc chọn "Tất cả bài viết".</p>
            </div>
          `;
          return;
        }
        archiveMount.innerHTML = filtered.map(buildCardHTML).join('');
      }

      renderFilteredArchive();

      const filterBtns = document.querySelectorAll('[data-nutrition-filter]');
      filterBtns.forEach((btn) => {
        btn.addEventListener('click', function () {
          activeCat = btn.getAttribute('data-nutrition-filter') || 'all';
          filterBtns.forEach((b) => b.classList.remove('is-active'));
          btn.classList.add('is-active');
          renderFilteredArchive();
        });
      });

      const searchInput = document.getElementById('nutrition-search-input');
      if (searchInput) {
        searchInput.addEventListener('input', function () {
          searchQuery = searchInput.value || '';
          renderFilteredArchive();
        });
      }

      document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-post-id]');
        if (!trigger) return;
        const postId = trigger.getAttribute('data-post-id');
        const found = posts.find((p) => p.id === postId);
        if (found && (archiveMount.contains(trigger) || (featuredMount && featuredMount.contains(trigger)))) {
          e.preventDefault();
          openArticleDetailModal(found);
        }
      });

      // Open article automatically if URL hash matches #post-<id>
      if (window.location.hash && window.location.hash.startsWith('#post-')) {
        const targetId = window.location.hash.replace('#post-', '');
        const matched = posts.find((p) => p.id === targetId);
        if (matched) {
          setTimeout(() => openArticleDetailModal(matched), 250);
        }
      }
    }
  }

  function openArticleDetailModal(post) {
    let dialog = document.getElementById('article-detail-dialog');
    if (!dialog) {
      dialog = document.createElement('dialog');
      dialog.id = 'article-detail-dialog';
      dialog.setAttribute('closedby', 'any');
      dialog.setAttribute('aria-labelledby', 'article-dialog-title');
      dialog.style.cssText = 'border:none;border-radius:32px;max-width:780px;width:calc(100% - 32px);max-height:88vh;overflow-y:auto;padding:0;margin:auto;background:#FFFFFF;box-shadow:0 28px 72px rgba(37,61,73,0.28);';
      document.body.appendChild(dialog);

      // Fallback for browsers without closedby support per Modern Web Guidance (light-dismiss-a-dialog)
      if (!('closedBy' in HTMLDialogElement.prototype)) {
        dialog.addEventListener('click', (event) => {
          if (event.target !== dialog) return;
          const rect = dialog.getBoundingClientRect();
          const isDialogContent =
            rect.top <= event.clientY &&
            event.clientY <= rect.top + rect.height &&
            rect.left <= event.clientX &&
            event.clientX <= rect.left + rect.width;
          if (isDialogContent) return;
          dialog.close();
        });
      }
    }

    const imgUrl = resolveImagePath(post.image);
    dialog.innerHTML = `
      <div style="padding:clamp(22px, 4vw, 36px);">
        <form method="dialog" style="position:sticky;top:0;float:right;z-index:2;">
          <button type="submit" aria-label="Đóng bài viết" style="width:40px;height:40px;border-radius:999px;border:1px solid rgba(37,61,73,0.12);background:#F5F9F4;cursor:pointer;font-weight:800;">✕</button>
        </form>
        <span class="eyebrow eyebrow--green">${post.category}</span>
        <h2 id="article-dialog-title" style="margin-bottom:10px; padding-right:48px;">${post.title}</h2>
        <p class="caption" style="margin-bottom:20px; color:var(--color-text-muted);">${post.author} • ${post.readTime} • Cập nhật: ${post.publishedAt}</p>
        <div style="border-radius:22px;overflow:hidden;margin-bottom:24px;background:#EBF5FB;">
          <img src="${imgUrl}" alt="${post.title}" style="width:100%;height:auto;display:block;object-fit:contain;">
        </div>
        <div style="color:#253D49;line-height:1.78;font-size:1.05rem;">
          ${post.content}
        </div>
        <div style="margin-top:28px; padding-top:20px; border-top:1px solid rgba(37,61,73,0.08); display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px;">
          <span class="caption">Cần giải đáp thêm kiến thức dinh dưỡng cho bé?</span>
          <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="btn btn--sunny">
            <span>Tư vấn Online</span>
            <span class="btn__icon-circle" aria-hidden="true">↗</span>
          </a>
        </div>
      </div>
    `;

    dialog.showModal();
  }

  function initLeadForms() {
    const forms = document.querySelectorAll('[data-miwako-lead-form]');
    forms.forEach((form) => {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(form);
        const payload = {
          parentName: formData.get('parentName') || '',
          email: formData.get('email') || '',
          childAge: formData.get('childAge') || '',
          productInterest: formData.get('productInterest') || 'Cẩm nang Miwako & Miwako A+',
          concern: formData.get('concern') || '',
          sourcePage: window.location.pathname
        };

        if (window.MiwakoDB) {
          window.MiwakoDB.addLead(payload);
        }

        const feedbackEl = form.querySelector('[data-form-feedback]');
        if (feedbackEl) {
          feedbackEl.style.display = 'block';
          feedbackEl.textContent = 'Cảm ơn Ba/Mẹ! Miwako Việt Nam đã ghi nhận địa chỉ Email và thông tin cơ bản để gửi tài liệu cẩm nang dinh dưỡng phù hợp.';
        }
        form.reset();
      });
    });
  }

  function initGlossarySearchAndFilter() {
    const searchInput = document.getElementById('glossary-search-input');
    const filterBtns = document.querySelectorAll('[data-glossary-filter]');
    const cards = document.querySelectorAll('[data-glossary-cat]');
    if (!cards.length) return;

    let activeCategory = 'all';
    let currentQuery = '';

    function applyFilter() {
      const q = currentQuery.trim().toLowerCase();
      cards.forEach((card) => {
        const cat = card.getAttribute('data-glossary-cat');
        const text = card.textContent.toLowerCase();
        const matchesCat = activeCategory === 'all' || cat === activeCategory;
        const matchesQuery = !q || text.includes(q);
        card.style.display = matchesCat && matchesQuery ? '' : 'none';
      });
    }

    if (searchInput) {
      searchInput.addEventListener('input', function () {
        currentQuery = searchInput.value || '';
        applyFilter();
      });
    }

    filterBtns.forEach((btn) => {
      btn.addEventListener('click', function () {
        activeCategory = btn.getAttribute('data-glossary-filter') || 'all';
        filterBtns.forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        applyFilter();
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    renderEditorialNutritionCards();
    initRevealAnimations();
    initLookbookAndLightbox();
    initProductGallerySwitcher();
    initGlossarySearchAndFilter();
    initLeadForms();
  });
})();
