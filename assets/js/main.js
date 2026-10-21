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
      if (path.includes(dir)) return '../';
    }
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
    // 1. Category Filter for Bento Lookbook Gallery
    const filterButtons = document.querySelectorAll('[data-lookbook-filter]');
    const bentoItems = document.querySelectorAll('[data-lookbook-cat]');

    if (filterButtons.length && bentoItems.length) {
      filterButtons.forEach((btn) => {
        btn.addEventListener('click', function () {
          const cat = btn.getAttribute('data-lookbook-filter');
          filterButtons.forEach((b) => b.classList.remove('is-active'));
          btn.classList.add('is-active');

          bentoItems.forEach((item) => {
            const itemCat = item.getAttribute('data-lookbook-cat');
            if (cat === 'all' || itemCat === cat) {
              item.style.display = '';
            } else {
              item.style.display = 'none';
            }
          });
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
        const title = trigger.getAttribute('data-lightbox-title') || 'Không gian dinh dưỡng sữa hạt Miwako';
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
          const fitMode = thumb.getAttribute('data-gallery-fit') || 'cover';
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
    if (!homeMount && !archiveMount) return;
    if (!window.MiwakoDB) return;

    const prefix = getPrefix();
    const posts = window.MiwakoDB.getPublishedPosts();

    function buildCardHTML(post) {
      const imgUrl = resolveImagePath(post.image);
      const targetHref = homeMount
        ? `${prefix}dinh-duong/index.html#post-${post.id}`
        : `#post-${post.id}`;

      return `
        <article class="editorial-card reveal is-visible" id="post-${post.id}">
          <a href="${targetHref}" class="editorial-card__media" data-post-id="${post.id}">
            <img src="${imgUrl}" alt="${post.title}" width="640" height="400" loading="lazy" decoding="async">
          </a>
          <div class="editorial-card__body">
            <span class="editorial-card__tag">${post.category}</span>
            <h3 class="editorial-card__title">
              <a href="${targetHref}" data-post-id="${post.id}">${post.title}</a>
            </h3>
            <p class="editorial-card__excerpt">${post.excerpt}</p>
            <a href="${targetHref}" class="editorial-card__link" data-post-id="${post.id}">
              Khám phá cùng Mẹ <span aria-hidden="true">→</span>
            </a>
          </div>
        </article>
      `;
    }

    if (homeMount) {
      homeMount.innerHTML = posts.slice(0, 3).map(buildCardHTML).join('');
    }

    if (archiveMount) {
      archiveMount.innerHTML = posts.map(buildCardHTML).join('');
      archiveMount.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-post-id]');
        if (!trigger) return;
        const postId = trigger.getAttribute('data-post-id');
        const found = posts.find((p) => p.id === postId);
        if (found) {
          e.preventDefault();
          openArticleDetailModal(found);
        }
      });
    }
  }

  function openArticleDetailModal(post) {
    let modal = document.getElementById('article-detail-modal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'article-detail-modal';
      modal.style.cssText = 'position:fixed;inset:0;z-index:200;background:rgba(37,61,73,0.68);backdrop-filter:blur(10px);display:flex;align-items:center;justify-content:center;padding:20px;';
      document.body.appendChild(modal);
    }

    const imgUrl = resolveImagePath(post.image);
    modal.innerHTML = `
      <div style="background:#FFFFFF;border-radius:32px;max-width:760px;width:100%;max-height:88vh;overflow-y:auto;padding:32px;position:relative;box-shadow:0 24px 64px rgba(37,61,73,0.22);">
        <button type="button" id="close-article-modal" aria-label="Đóng bài viết" style="position:sticky;top:0;float:right;width:40px;height:40px;border-radius:999px;border:1px solid rgba(37,61,73,0.12);background:#F5F9F4;cursor:pointer;font-weight:800;">✕</button>
        <span class="eyebrow eyebrow--green">${post.category}</span>
        <h2 style="margin-bottom:12px;">${post.title}</h2>
        <p class="caption" style="margin-bottom:20px;">${post.author} • ${post.readTime}</p>
        <div style="aspect-ratio:16/9;border-radius:22px;overflow:hidden;margin-bottom:24px;background:#EBF5FB;">
          <img src="${imgUrl}" alt="${post.title}" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div style="color:#253D49;line-height:1.75;font-size:1.05rem;">
          ${post.content}
        </div>
      </div>
    `;
    modal.style.display = 'flex';

    modal.querySelector('#close-article-modal').addEventListener('click', function () {
      modal.style.display = 'none';
    });
    modal.addEventListener('click', function (e) {
      if (e.target === modal) modal.style.display = 'none';
    });
  }

  function initLeadForms() {
    const forms = document.querySelectorAll('[data-miwako-lead-form]');
    forms.forEach((form) => {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(form);
        const payload = {
          parentName: formData.get('parentName') || '',
          phone: formData.get('phone') || '',
          childAge: formData.get('childAge') || '',
          productInterest: formData.get('productInterest') || 'Miwako & Miwako A+',
          concern: formData.get('concern') || '',
          sourcePage: window.location.pathname
        };

        if (window.MiwakoDB) {
          window.MiwakoDB.addLead(payload);
        }

        const feedbackEl = form.querySelector('[data-form-feedback]');
        if (feedbackEl) {
          feedbackEl.style.display = 'block';
          feedbackEl.textContent = 'Cảm ơn Ba/Mẹ! Chuyên viên dinh dưỡng Miwako Việt Nam đã ghi nhận thông tin và sẽ liên hệ hỗ trợ sớm nhất.';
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
