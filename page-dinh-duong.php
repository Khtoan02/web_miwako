<?php
/**
 * Template Name: Dinh Dưỡng
 * @package Miwako_Vietnam
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main>
    <!-- SEMANTIC BREADCRUMB NAVIGATION FOR GOOGLE SITELINKS & SERP PATH -->
    <nav class="seo-breadcrumb" aria-label="Breadcrumb">
      <ol class="seo-breadcrumb__list">
        <li class="seo-breadcrumb__item">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="seo-breadcrumb__link">Trang chủ Miwako</a>
        </li>
        <li class="seo-breadcrumb__item">
          <span class="seo-breadcrumb__current" aria-current="page">Chuyên mục Dinh dưỡng cho bé</span>
        </li>
      </ol>
    </nav>
    <!-- EDITORIAL HERO WITH LIFESTYLE PHOTOGRAPHY -->
    <section class="hero" aria-labelledby="nutrition-page-title">
      <div class="container hero__grid">
        <div class="hero__content reveal is-visible">
          <span class="eyebrow eyebrow--green">TUYẾN NỘI DUNG DINH DƯỠNG &amp; SỨC KHỎE</span>
          <h1 id="nutrition-page-title" class="hero__title">
            CẨM NANG <span class="hero__title-highlight">DINH DƯỠNG &amp; SỨC KHỎE</span> CHO BÉ YÊU
          </h1>
          <p class="hero__desc">
            Nơi tổng hợp kiến thức khoa học nền tảng về dinh dưỡng hạt mầm hữu cơ, chăm sóc tiêu hóa, giải pháp cho trẻ dị ứng đạm bò (CMPA), phát triển trí não – chiều cao và thực đơn bữa phụ hàng ngày.
          </p>
          <div class="hero__actions">
            <a href="#chuyen-muc-bai-viet" class="btn btn--primary">
              <span>Khám phá bài viết</span>
              <span class="btn__icon-circle" aria-hidden="true">↓</span>
            </a>
            <a href="<?php echo esc_url( miwako_page_url( 'thuat-ngu' ) ); ?>" class="btn btn--sunny">
              <span>Từ điển thuật ngữ</span>
              <span class="btn__icon-circle" aria-hidden="true">→</span>
            </a>
          </div>
        </div>

        <div class="reveal is-visible">
          <div class="art-bezel">
            <div class="art-bezel__inner" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-18.webp' ) ); ?>" data-lightbox-title="Đồng hành cùng cha mẹ trên hành trình nuôi con khỏe mạnh, thông minh" data-lightbox-tag="GÓC CHA MẸ" style="cursor:pointer;">
              <img
                src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-18.webp' ) ); ?>"
                alt="Bố mẹ đọc sách cùng bé yêu"
                width="800"
                height="1200"
                fetchpriority="high"
                decoding="async"
                style="width:100%; height:auto; display:block;"
              >
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FEATURED SPOTLIGHT + SEARCH & CATEGORY FILTER + ARTICLE ARCHIVE -->
    <section id="chuyen-muc-bai-viet" class="section section--white" aria-labelledby="archive-heading">
      <div class="container">
        <!-- Featured Spotlight Mount -->
        <div id="nutrition-featured-mount"></div>

        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--sky">THƯ VIỆN KIẾN THỨC CHA MẸ</span>
          <h2 id="archive-heading">DANH SÁCH BÀI VIẾT DINH DƯỠNG &amp; SỨC KHỎE</h2>
          <p class="text-body-lg">
            Chọn chủ đề quan tâm hoặc nhập từ khóa để tìm nhanh bài viết phù hợp với độ tuổi và thể trạng của bé.
          </p>
        </div>

        <!-- Search Input -->
        <div class="glossary-search-bar reveal">
          <svg class="glossary-search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input
            type="search"
            id="nutrition-search-input"
            class="glossary-search-input"
            placeholder="Tìm bài viết: GABA, ngủ ngon, dị ứng đạm bò, chiều cao, bữa phụ..."
            aria-label="Tìm kiếm bài viết dinh dưỡng và sức khỏe"
          >
        </div>

        <!-- Category Tabs -->
        <div class="lookbook-filters reveal" role="tablist" aria-label="Bộ lọc chuyên mục bài viết">
          <button type="button" class="lookbook-filter-btn is-active" data-nutrition-filter="all">Tất cả bài viết</button>
          <button type="button" class="lookbook-filter-btn" data-nutrition-filter="Dinh dưỡng hạt hữu cơ">🌱 Dinh dưỡng hạt hữu cơ</button>
          <button type="button" class="lookbook-filter-btn" data-nutrition-filter="Sức khỏe & Tiêu hóa">🛡️ Sức khỏe &amp; tiêu hóa</button>
          <button type="button" class="lookbook-filter-btn" data-nutrition-filter="Trí não & Chiều cao">🧠 Trí não &amp; chiều cao</button>
          <button type="button" class="lookbook-filter-btn" data-nutrition-filter="Thực đơn & Mẹo cùng Mẹ">🥣 Thực đơn &amp; mẹo cùng mẹ</button>
        </div>

        <!-- Editorial Grid -->
        <div id="nutrition-archive-grid" class="editorial-grid"></div>
      </div>
    </section>

    <!-- QUICK KNOWLEDGE LINKS: CERTIFICATIONS & GLOSSARY -->
    <section class="section section--natural">
      <div class="container">
        <div class="authenticity-grid">
          <div class="authenticity-card reveal">
            <span class="eyebrow eyebrow--sky">HIỂU SÂU VỀ NHÃN SẢN PHẨM</span>
            <h3 style="font-size:1.45rem; margin-bottom:10px;">GIẢI MÃ CHỨNG NHẬN QUỐC TẾ &amp; 6 BIỂU TƯỢNG</h3>
            <p style="color:var(--color-text-secondary); margin-bottom:20px;">
              Tìm hiểu ý nghĩa của chứng nhận <strong>USDA Organic</strong>, <strong>GMP</strong>, giải thưởng <strong>Asia Pacific Super Health Brand</strong> và bộ 6 biểu tượng an toàn trên vỏ lon Miwako.
            </p>
            <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) ); ?>" class="btn btn--primary">
              <span>Xem trang chứng nhận &amp; biểu tượng</span>
              <span class="btn__icon-circle" aria-hidden="true">→</span>
            </a>
          </div>

          <div class="authenticity-card reveal">
            <span class="eyebrow eyebrow--yellow">TRA CỨU KHOA HỌC</span>
            <h3 style="font-size:1.45rem; margin-bottom:10px;">TỪ ĐIỂN THUẬT NGỮ DINH DƯỠNG &amp; DỊ ỨNG</h3>
            <p style="color:var(--color-text-secondary); margin-bottom:20px;">
              Tra cứu nhanh các thuật ngữ <strong>GABA</strong>, <strong>Choline</strong>, <strong>ALA Omega-3</strong>, <strong>FOS</strong>, <strong>CMPA</strong>, <strong>Lactose</strong> và <strong>G6PD</strong> dành cho phụ huynh.
            </p>
            <a href="<?php echo esc_url( miwako_page_url( 'thuat-ngu' ) ); ?>" class="btn btn--sunny">
              <span>Mở từ điển thuật ngữ</span>
              <span class="btn__icon-circle" aria-hidden="true">→</span>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php
get_footer();
