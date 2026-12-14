<?php
/**
 * Front Page Template
 * @package Miwako_Vietnam
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main>
    <!-- 02. FULL-BLEED SCENIC HERO BANNER (SKY, TRAVERTINE PEDESTALS, GRAINS & OFFICIAL CANS) -->
    <section class="scenic-hero" aria-labelledby="hero-heading">
      <div class="scenic-hero__stage">
        <img
          src="<?php echo esc_url( miwako_asset_url( 'images/home-v2/hero-stage.webp?v=20261023v22' ) ); ?>"
          alt="Bộ đôi dinh dưỡng công thức hữu cơ Miwako A+ và dinh dưỡng hữu cơ Miwako chính hãng trên bàn đá cùng các loại hạt hữu cơ"
          width="1376"
          height="680"
          fetchpriority="high"
          decoding="async"
        >

        <div class="scenic-hero__content">
          <h1 id="hero-heading" class="scenic-hero__headline">
            <span class="scenic-hero__line-white">KHÔN LỚN</span>
            <span class="scenic-hero__line-yellow">RẠNG RỠ HƠN</span>
          </h1>
          <p class="scenic-hero__sub">
            DINH DƯỠNG TỐT HƠN<br>
            TƯƠNG LAI RẠNG RỠ HƠN
          </p>
        </div>

        <!-- Interactive Clickable Hotspots over the Two Official Cans -->
        <a href="<?php echo esc_url( miwako_page_url( 'miwako-a-plus' ) ); ?>" class="scenic-hero__hotspot scenic-hero__hotspot--aplus" aria-label="Xem chi tiết sản phẩm Miwako A+"></a>
        <a href="<?php echo esc_url( miwako_page_url( 'miwako' ) ); ?>" class="scenic-hero__hotspot scenic-hero__hotspot--miwako" aria-label="Xem chi tiết sản phẩm Miwako"></a>
      </div>
    </section>

    <!-- 03–06. SCENIC HOMEPAGE V2 STACK (MATCHING REFERENCE MOCKUP) -->
    <div class="home-v2-main">
      <!-- 03. FOUR MINIMALIST PASTEL PILLAR CARDS -->
      <section aria-label="4 giá trị cốt lõi của Miwako" class="home-pillars-grid reveal is-visible">
        <a href="<?php echo esc_url( miwako_page_url( 'cau-chuyen-thuong-hieu' ) ); ?>" class="home-pillar-card">
          <span class="home-pillar-card__circle home-pillar-card__circle--green" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
              <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
            </svg>
          </span>
          <span class="home-pillar-card__label">TỰ NHIÊN</span>
        </a>

        <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) ); ?>" class="home-pillar-card">
          <span class="home-pillar-card__circle home-pillar-card__circle--yellow" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              <path d="m9 12 2 2 4-4"></path>
            </svg>
          </span>
          <span class="home-pillar-card__label">BỔ DƯỠNG</span>
        </a>

        <a href="<?php echo esc_url( miwako_page_url( 'thuat-ngu' ) ); ?>" class="home-pillar-card">
          <span class="home-pillar-card__circle home-pillar-card__circle--blue" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="9"></circle>
              <path d="M9 10h.01"></path>
              <path d="M15 10h.01"></path>
              <path d="M9.5 15a3.5 3.5 0 0 0 5 0"></path>
              <path d="M12 3c-1.5 1.5-1.5 3 0 4"></path>
            </svg>
          </span>
          <span class="home-pillar-card__label">CHO BÉ YÊU</span>
        </a>

        <a href="<?php echo esc_url( miwako_page_url( 'dinh-duong' ) ); ?>" class="home-pillar-card">
          <span class="home-pillar-card__circle home-pillar-card__circle--pink" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
            </svg>
          </span>
          <span class="home-pillar-card__label">RẠNG RỠ HƠN</span>
        </a>
      </section>

      <!-- 04. TWO SIDE-BY-SIDE SCENIC PRODUCT BANNERS (MIWAKO A+ & MIWAKO) -->
      <section id="san-pham" aria-label="Bộ đôi sản phẩm Miwako A+ và Miwako" class="scenic-products-grid reveal">
        <!-- Left Banner: MIWAKO A+ -->
        <a href="<?php echo esc_url( miwako_page_url( 'miwako-a-plus' ) ); ?>" class="scenic-product-banner scenic-product-banner--aplus" aria-label="Khám phá sản phẩm Miwako A+">
          <img
            src="<?php echo esc_url( miwako_asset_url( 'images/home-v2/card-aplus.webp?v=20261023v22' ) ); ?>"
            alt="Dinh dưỡng công thức hữu cơ Miwako A+ trên bệ đá cùng muỗng hạt hữu cơ"
            width="1376"
            height="768"
            decoding="sync"
          >
          <div class="scenic-product-banner__overlay">
            <span class="scenic-product-banner__tag">CHUYÊN BIỆT 1 – 6 TUỔI</span>
            <h2 class="scenic-product-banner__title">MIWAKO A+</h2>
            <span class="scenic-pill-arrow scenic-pill-arrow--gold" aria-hidden="true">→</span>
          </div>
        </a>

        <!-- Right Banner: MIWAKO -->
        <a href="<?php echo esc_url( miwako_page_url( 'miwako' ) ); ?>" class="scenic-product-banner scenic-product-banner--miwako" aria-label="Khám phá sản phẩm Miwako">
          <img
            src="<?php echo esc_url( miwako_asset_url( 'images/home-v2/card-miwako.webp?v=20261023v22' ) ); ?>"
            alt="Dinh dưỡng hữu cơ Miwako trên bệ đá dưới bầu trời xanh"
            width="1376"
            height="768"
            decoding="sync"
          >
          <div class="scenic-product-banner__overlay">
            <span class="scenic-product-banner__tag">TỪ 12 THÁNG &amp; GIA ĐÌNH</span>
            <h2 class="scenic-product-banner__title">MIWAKO</h2>
            <span class="scenic-pill-arrow scenic-pill-arrow--blue" aria-hidden="true">→</span>
          </div>
        </a>
      </section>

      <!-- 05. WIDE SCENIC REAL INGREDIENTS BANNER -->
      <section id="nguyen-lieu" aria-labelledby="real-ingredients-heading" class="reveal">
        <a href="<?php echo esc_url( miwako_page_url( 'cau-chuyen-thuong-hieu' ) ); ?>" class="scenic-wide-banner" aria-label="Khám phá câu chuyện sản phẩm và nguyên liệu hạt hữu cơ thuần khiết">
          <img
            src="<?php echo esc_url( miwako_asset_url( 'images/home-v2/banner-real-ingredients.webp?v=20261023v22' ) ); ?>"
            alt="Các bát hạt diêm mạch, gạo lứt nảy mầm, hạt kê vàng và đậu hữu cơ nguyên bản"
            width="1376"
            height="520"
            decoding="sync"
          >
          <div class="scenic-wide-banner__overlay">
            <h2 id="real-ingredients-heading" class="scenic-wide-banner__title scenic-wide-banner__title--green">
              NGUYÊN LIỆU<br>THUẦN KHIẾT
            </h2>
            <span class="scenic-wide-banner__sub">Khám phá câu chuyện sản phẩm &amp; 4 hạt mầm →</span>
          </div>
        </a>
      </section>

      <!-- 06. WIDE SCENIC MOTHER & CHILD BANNER (A BRIGHTER TOMORROW) -->
      <section aria-labelledby="brighter-tomorrow-heading" class="reveal">
        <a href="<?php echo esc_url( miwako_page_url( 'dinh-duong' ) ); ?>" class="scenic-wide-banner" aria-label="Chuyên mục khoa học dinh dưỡng đồng hành cùng cha mẹ">
          <img
            src="<?php echo esc_url( miwako_asset_url( 'images/home-v2/banner-brighter-tomorrow.webp?v=20261023v22' ) ); ?>"
            alt="Khoảnh khắc hạnh phúc rạng rỡ của mẹ và bé dưới ánh nắng ban mai"
            width="1376"
            height="520"
            decoding="sync"
          >
          <div class="scenic-wide-banner__overlay">
            <h2 id="brighter-tomorrow-heading" class="scenic-wide-banner__title scenic-wide-banner__title--blue">
              TƯƠNG LAI<br>RẠNG RỠ HƠN
            </h2>
            <span class="scenic-wide-banner__sub">Chuyên mục khoa học dinh dưỡng cho bé →</span>
            <span class="scenic-pill-arrow scenic-pill-arrow--outline-blue" aria-hidden="true">→</span>
          </div>
        </a>
      </section>
    </div>

    <!-- 07. VISUAL LOOKBOOK — FULL-WIDTH UNCROPPED COMPLETE PHOTOGRAPHY GALLERY (ALL 28 PHOTOS) -->
    <section id="lookbook" class="section section--warm-embrace" aria-labelledby="lookbook-heading">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--yellow">THƯ VIỆN HÌNH ẢNH TOÀN DIỆN</span>
          <h2 id="lookbook-heading">TRỌN BỘ KHOẢNH KHẮC CÙNG MIWAKO</h2>
        </div>

        <div class="lookbook-filters reveal" role="tablist" aria-label="Bộ lọc thư viện ảnh">
          <button type="button" class="lookbook-filter-btn is-active" data-lookbook-filter="all">Tất cả hình ảnh (28)</button>
          <button type="button" class="lookbook-filter-btn" data-lookbook-filter="family">Gia đình &amp; bé</button>
          <button type="button" class="lookbook-filter-btn" data-lookbook-filter="art">Nghệ thuật hạt hữu cơ</button>
          <button type="button" class="lookbook-filter-btn" data-lookbook-filter="studio">Không gian studio</button>
        </div>
      </div>

      <div class="lookbook-fullbleed">
        <div class="bento-gallery reveal">
          <!-- 1 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-16.webp' ) ); ?>" data-lightbox-title="Bữa sáng ngập tràn tiếng cười của mẹ và bé" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-16.webp' ) ); ?>" alt="Mẹ và bé gái cùng uống Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Bữa sáng ấm áp bên con</p>
              </div>
            </div>
          </div>

          <!-- 2 -->
          <div class="bento-item" data-lookbook-cat="art" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-07.webp' ) ); ?>" data-lightbox-title="Nghệ thuật sắp đặt hạt hữu cơ Miwako A+" data-lightbox-tag="NGHỆ THUẬT HẠT HỮU CƠ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-07.webp' ) ); ?>" alt="Nghệ thuật hạt hữu cơ A+" width="1024" height="1536" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">NGHỆ THUẬT HẠT HỮU CƠ</span>
                <p class="bento-item__title">Tinh hoa các loại hạt A+</p>
              </div>
            </div>
          </div>

          <!-- 3 -->
          <div class="bento-item" data-lookbook-cat="art" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-05.webp' ) ); ?>" data-lightbox-title="Dòng dinh dưỡng hạt sánh mịn tự nhiên" data-lightbox-tag="NGHỆ THUẬT HẠT HỮU CƠ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-05.webp' ) ); ?>" alt="Rót dinh dưỡng hạt sánh mịn ngoài trời" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">NGHỆ THUẬT HẠT HỮU CƠ</span>
                <p class="bento-item__title">Sánh mịn tự nhiên</p>
              </div>
            </div>
          </div>

          <!-- 4 -->
          <div class="bento-item" data-lookbook-cat="studio" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-21.webp' ) ); ?>" data-lightbox-title="Nhịp điệu dinh dưỡng từ hạt mầm" data-lightbox-tag="KHÔNG GIAN STUDIO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-21.webp' ) ); ?>" alt="Pattern nghệ thuật ly dinh dưỡng hạt và muỗng gỗ" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">KHÔNG GIAN STUDIO</span>
                <p class="bento-item__title">Nhịp điệu hạt mầm</p>
              </div>
            </div>
          </div>

          <!-- 5 -->
          <div class="bento-item" data-lookbook-cat="art" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-04.webp' ) ); ?>" data-lightbox-title="Trọn vẹn dưỡng chất từ thiên nhiên" data-lightbox-tag="NGHỆ THUẬT HẠT HỮU CƠ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-04.webp' ) ); ?>" alt="Đôi tay nâng lon Miwako A+ và bát hạt hữu cơ" width="1024" height="1536" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">NGHỆ THUẬT HẠT HỮU CƠ</span>
                <p class="bento-item__title">Nguồn hạt tuyển chọn</p>
              </div>
            </div>
          </div>

          <!-- 6 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-13.webp' ) ); ?>" data-lightbox-title="Chuyến dã ngoại cuối tuần của gia đình" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-13.webp' ) ); ?>" alt="Gia đình dã ngoại trên thảm cỏ" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Năng lượng dã ngoại cùng con</p>
              </div>
            </div>
          </div>

          <!-- 7 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-18.webp' ) ); ?>" data-lightbox-title="Giờ đọc sách ấm áp của bố mẹ và bé" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-18.webp' ) ); ?>" alt="Bố mẹ đọc sách cùng bé" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Cùng con khôn lớn mỗi ngày</p>
              </div>
            </div>
          </div>

          <!-- 8 -->
          <div class="bento-item" data-lookbook-cat="studio" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-06.webp' ) ); ?>" data-lightbox-title="Sắc nắng ấm áp của Miwako A+" data-lightbox-tag="KHÔNG GIAN STUDIO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-06.webp' ) ); ?>" alt="Concept nghệ thuật Miwako A+" width="1121" height="1403" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">KHÔNG GIAN STUDIO</span>
                <p class="bento-item__title">Sắc vàng ấm áp</p>
              </div>
            </div>
          </div>

          <!-- 9 -->
          <div class="bento-item" data-lookbook-cat="studio" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-19.webp' ) ); ?>" data-lightbox-title="Không gian tuổi thơ dịu lành" data-lightbox-tag="KHÔNG GIAN STUDIO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-19.webp' ) ); ?>" alt="Flatlay gấu gỗ Bắc Cực và Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">KHÔNG GIAN STUDIO</span>
                <p class="bento-item__title">Thân thiện với thiên nhiên</p>
              </div>
            </div>
          </div>

          <!-- 10 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-17.webp' ) ); ?>" data-lightbox-title="Bữa điểm tâm gắn kết yêu thương" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-17.webp' ) ); ?>" alt="Bữa sáng gia đình cùng Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Khởi đầu ngày mới trọn vẹn</p>
              </div>
            </div>
          </div>

          <!-- 11 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-01.webp' ) ); ?>" data-lightbox-title="Khoảnh khắc dịu dàng của mẹ và bé bên ly dinh dưỡng hạt" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-01.webp' ) ); ?>" alt="Khoảnh khắc mẹ và bé cùng Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Dịu lành trong từng ngụm nhỏ</p>
              </div>
            </div>
          </div>

          <!-- 12 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-02.webp' ) ); ?>" data-lightbox-title="Tình yêu thương ấm áp trong gia đình" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-02.webp' ) ); ?>" alt="Gia đình hạnh phúc bên Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Yêu thương đong đầy mỗi ngày</p>
              </div>
            </div>
          </div>

          <!-- 13 -->
          <div class="bento-item" data-lookbook-cat="studio" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-03.webp' ) ); ?>" data-lightbox-title="Vẻ đẹp thuần khiết của Miwako trong nắng sớm" data-lightbox-tag="KHÔNG GIAN STUDIO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-03.webp' ) ); ?>" alt="Lon Miwako trong ánh nắng tự nhiên" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">KHÔNG GIAN STUDIO</span>
                <p class="bento-item__title">Ánh nắng ban mai thuần khiết</p>
              </div>
            </div>
          </div>

          <!-- 14 -->
          <div class="bento-item" data-lookbook-cat="art" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-04.webp' ) ); ?>" data-lightbox-title="Giỏ picnic mây đan cùng ly dinh dưỡng hạt trên thảm cỏ" data-lightbox-tag="NGHỆ THUẬT HẠT HỮU CƠ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-04.webp' ) ); ?>" alt="Picnic ngoài trời cùng Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">NGHỆ THUẬT HẠT HỮU CƠ</span>
                <p class="bento-item__title">Bữa phụ thanh lành giữa thiên nhiên</p>
              </div>
            </div>
          </div>

          <!-- 15 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-06.webp' ) ); ?>" data-lightbox-title="Nụ cười rạng rỡ của mẹ và bé trong gian bếp sáng" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-06.webp' ) ); ?>" alt="Mẹ và bé trai uống Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Nụ cười rạng rỡ mỗi buổi sáng</p>
              </div>
            </div>
          </div>

          <!-- 16 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-07.webp' ) ); ?>" data-lightbox-title="Bố và bé cùng chơi lắp ghép gỗ sáng tạo" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-07.webp' ) ); ?>" alt="Bố và bé chơi xếp gỗ cùng Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Giờ chơi gắn kết cùng bố</p>
              </div>
            </div>
          </div>

          <!-- 17 -->
          <div class="bento-item" data-lookbook-cat="art" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-08.webp' ) ); ?>" data-lightbox-title="Bàn tiệc dinh dưỡng thực vật hữu cơ" data-lightbox-tag="NGHỆ THUẬT HẠT HỮU CƠ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-08.webp' ) ); ?>" alt="Bàn tiệc dinh dưỡng hạt hữu cơ Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">NGHỆ THUẬT HẠT HỮU CƠ</span>
                <p class="bento-item__title">Dinh dưỡng xanh từ hạt mầm</p>
              </div>
            </div>
          </div>

          <!-- 18 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-09.webp' ) ); ?>" data-lightbox-title="Bé yêu thích thú thưởng thức hương vị thanh ngọt tự nhiên" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-09.webp' ) ); ?>" alt="Bé uống dinh dưỡng hữu cơ Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Vị ngon bé thích mê</p>
              </div>
            </div>
          </div>

          <!-- 19 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-10.webp' ) ); ?>" data-lightbox-title="Mẹ chuẩn bị ly dinh dưỡng ấm áp cho con" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-10.webp' ) ); ?>" alt="Mẹ pha dinh dưỡng hữu cơ Miwako cho bé" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Sự chăm sóc dịu dàng của mẹ</p>
              </div>
            </div>
          </div>

          <!-- 20 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-11.webp' ) ); ?>" data-lightbox-title="Niềm vui khám phá thiên nhiên của bé" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-11.webp' ) ); ?>" alt="Bé vui chơi ngoài trời cùng Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Năng lượng khám phá thế giới</p>
              </div>
            </div>
          </div>

          <!-- 21 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-12.webp' ) ); ?>" data-lightbox-title="Phút giây thư giãn êm đềm của hai mẹ con" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-12.webp' ) ); ?>" alt="Mẹ và bé thư giãn cùng Miwako" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Khoảnh khắc bình yên bên mẹ</p>
              </div>
            </div>
          </div>

          <!-- 22 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-14.webp' ) ); ?>" data-lightbox-title="Cả nhà cùng tận hưởng ngày cuối tuần nắng đẹp" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-14.webp' ) ); ?>" alt="Gia đình vui chơi cuối tuần" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Trọn vẹn tiếng cười gia đình</p>
              </div>
            </div>
          </div>

          <!-- 23 -->
          <div class="bento-item" data-lookbook-cat="family" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-15.webp' ) ); ?>" data-lightbox-title="Tuổi thơ hạnh phúc trên đôi vai vững chãi của bố" data-lightbox-tag="GIA ĐÌNH & BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-15.webp' ) ); ?>" alt="Bố công kênh bé trong công viên" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">GIA ĐÌNH &amp; BÉ</span>
                <p class="bento-item__title">Vui khỏe lớn khôn mỗi ngày</p>
              </div>
            </div>
          </div>

          <!-- 24 -->
          <div class="bento-item" data-lookbook-cat="studio" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-20.webp' ) ); ?>" data-lightbox-title="Không gian sáng tạo với sắc xanh bầu trời Miwako" data-lightbox-tag="KHÔNG GIAN STUDIO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-20.webp' ) ); ?>" alt="Miwako Studio Concept" width="800" height="1200" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">KHÔNG GIAN STUDIO</span>
                <p class="bento-item__title">Sắc xanh bầu trời dịu mát</p>
              </div>
            </div>
          </div>

          <!-- 25 -->
          <div class="bento-item" data-lookbook-cat="studio" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-01.webp' ) ); ?>" data-lightbox-title="Góc bàn nhỏ ấm áp với đồ chơi gỗ và Miwako A+" data-lightbox-tag="KHÔNG GIAN STUDIO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-01.webp' ) ); ?>" alt="Miwako A+ cùng đồ chơi gỗ" width="1024" height="1536" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">KHÔNG GIAN STUDIO</span>
                <p class="bento-item__title">Góc nhỏ sáng tạo của bé</p>
              </div>
            </div>
          </div>

          <!-- 26 -->
          <div class="bento-item" data-lookbook-cat="art" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-02.webp' ) ); ?>" data-lightbox-title="Gian bếp sáng trong cùng các loại hạt nguyên bản" data-lightbox-tag="NGHỆ THUẬT HẠT HỮU CƠ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-02.webp' ) ); ?>" alt="Gian bếp sáng cùng Miwako A+" width="1024" height="1536" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">NGHỆ THUẬT HẠT HỮU CƠ</span>
                <p class="bento-item__title">Gian bếp sạch lành của mẹ</p>
              </div>
            </div>
          </div>

          <!-- 27 -->
          <div class="bento-item" data-lookbook-cat="studio" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-03.webp' ) ); ?>" data-lightbox-title="Đồng hành cùng bé trong những bài học đầu đời" data-lightbox-tag="KHÔNG GIAN STUDIO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-03.webp' ) ); ?>" alt="Bàn học của bé cùng Miwako A+" width="1024" height="1536" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">KHÔNG GIAN STUDIO</span>
                <p class="bento-item__title">Khơi nguồn trí tuệ tỏa sáng</p>
              </div>
            </div>
          </div>

          <!-- 28 -->
          <div class="bento-item" data-lookbook-cat="art" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-05.webp' ) ); ?>" data-lightbox-title="Sắc màu ấm áp của những muỗng hạt dinh dưỡng Miwako A+" data-lightbox-tag="NGHỆ THUẬT HẠT HỮU CƠ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-05.webp' ) ); ?>" alt="Muỗng gỗ hạt hữu cơ Miwako A+" width="1024" height="1536" loading="lazy">
              <div class="bento-item__overlay">
                <span class="bento-item__tag">NGHỆ THUẬT HẠT HỮU CƠ</span>
                <p class="bento-item__title">Đậm đà dưỡng chất tự nhiên</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 08. NUTRITION KNOWLEDGE — VISUAL MAGAZINE CARDS -->
    <section id="dinh-duong" class="section section--white" aria-labelledby="nutrition-heading">
      <div class="container">
        <div class="section-header reveal" style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:20px;max-width:100%;">
          <div>
            <span class="eyebrow eyebrow--sky">GÓC DINH DƯỠNG</span>
            <h2 id="nutrition-heading">KIẾN THỨC NUÔI CON KHỎE MẠNH</h2>
          </div>
          <a href="<?php echo esc_url( miwako_page_url( 'dinh-duong' ) ); ?>" class="btn btn--outline">
            <span>Tất cả bài viết</span>
            <span class="btn__icon-circle" aria-hidden="true">→</span>
          </a>
        </div>

        <div id="home-nutrition-grid" class="editorial-grid"></div>
      </div>
    </section>

    <!-- 09. INTERNATIONAL CERTIFICATIONS & AWARDS (INDIVIDUAL HIGH-RES BADGES, NO FORMS) -->
    <section id="xac-thuc" class="section section--sky-soft" aria-labelledby="authenticity-heading">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--green">BẢO CHỨNG CHẤT LƯỢNG TOÀN CẦU</span>
          <h2 id="authenticity-heading">CHỨNG NHẬN &amp; GIẢI THƯỞNG QUỐC TẾ</h2>
          <p class="text-body-lg">
            Mỗi lon <strong>Miwako</strong> và <strong>Miwako A+</strong> đều trải qua quy trình kiểm định khắt khe về nguồn nguyên liệu hữu cơ, thực hành sản xuất tốt và tiêu chuẩn an toàn thuần thực vật.
          </p>
        </div>

        <!-- 3 Major Certifications & Awards (Separated Individual Cards) -->
        <div class="cert-showcase-grid reveal">
          <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#usda-organic' ); ?>" class="cert-showcase-card">
            <div class="cert-showcase-card__seal">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-usda-organic.webp?v=20261023v22' ) ); ?>" alt="Chứng nhận Hữu cơ USDA Organic" width="112" height="112">
            </div>
            <span class="cert-showcase-card__org">Bộ Nông Nghiệp Hoa Kỳ</span>
            <h3 class="cert-showcase-card__title">CHỨNG NHẬN USDA ORGANIC</h3>
            <p class="cert-showcase-card__desc">
              Đảm bảo thành phần nông nghiệp hữu cơ tinh khiết, không thuốc trừ sâu, không phân bón hóa học và chất bảo quản tổng hợp.
            </p>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#gmp-certified' ); ?>" class="cert-showcase-card">
            <div class="cert-showcase-card__seal">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-gmp-certified.webp?v=20261023v22' ) ); ?>" alt="Chứng nhận Thực hành Sản xuất Tốt GMP" width="112" height="112">
            </div>
            <span class="cert-showcase-card__org">Bộ Y Tế Malaysia</span>
            <h3 class="cert-showcase-card__title">CHỨNG NHẬN CHUẨN GMP</h3>
            <p class="cert-showcase-card__desc">
              Dây chuyền sản xuất khép kín tại nhà máy Omega Health Products đạt chuẩn Thực hành Sản xuất Tốt quốc tế, an toàn đồng nhất trên từng lô.
            </p>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#super-health-brand' ); ?>" class="cert-showcase-card">
            <div class="cert-showcase-card__seal">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-health-brand.webp?v=20261023v22' ) ); ?>" alt="Giải thưởng Asia Pacific Super Health Brand" width="112" height="112">
            </div>
            <span class="cert-showcase-card__org">Châu Á – Thái Bình Dương</span>
            <h3 class="cert-showcase-card__title">SUPER HEALTH BRAND</h3>
            <p class="cert-showcase-card__desc">
              Giải thưởng vinh danh thương hiệu chăm sóc sức khỏe uy tín hàng đầu khu vực Châu Á – Thái Bình Dương được chuyên gia và phụ huynh tin chọn.
            </p>
          </a>
        </div>

        <!-- 6 Individual Free-From & Plant-Based Packaging Symbols -->
        <div class="freefrom-showcase-grid reveal">
          <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#bo-bieu-tuong-6-khong' ); ?>" class="freefrom-showcase-item">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-dairy.webp?v=20261023v22' ) ); ?>" alt="No Added Dairy - Không đạm bò" width="72" height="72">
            <strong>NO ADDED DAIRY</strong>
            <span>Không chứa đạm sữa bò</span>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#bo-bieu-tuong-6-khong' ); ?>" class="freefrom-showcase-item">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-lactose.webp?v=20261023v22' ) ); ?>" alt="No Added Lactose - Không đường Lactose" width="72" height="72">
            <strong>NO ADDED LACTOSE</strong>
            <span>Không đường Lactose</span>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#bo-bieu-tuong-6-khong' ); ?>" class="freefrom-showcase-item">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-gluten.webp?v=20261023v22' ) ); ?>" alt="No Added Gluten - Không chứa Gluten" width="72" height="72">
            <strong>NO ADDED GLUTEN</strong>
            <span>Không chứa Gluten</span>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#bo-bieu-tuong-6-khong' ); ?>" class="freefrom-showcase-item">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-soy.webp?v=20261023v22' ) ); ?>" alt="No Added Soy - Không chứa đậu nành" width="72" height="72">
            <strong>NO ADDED SOY</strong>
            <span>Không chứa đậu nành</span>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#bo-bieu-tuong-6-khong' ); ?>" class="freefrom-showcase-item">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-vegan.webp?v=20261023v22' ) ); ?>" alt="100% Vegan - Thuần thực vật" width="72" height="72">
            <strong>100% VEGAN</strong>
            <span>Thuần thực vật tự nhiên</span>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#bo-bieu-tuong-6-khong' ); ?>" class="freefrom-showcase-item">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-non-gmo.webp?v=20261023v22' ) ); ?>" alt="Non-GMO - Không biến đổi gen" width="72" height="72">
            <strong>NON-GMO</strong>
            <span>Không biến đổi gen</span>
          </a>
        </div>

        <div class="reveal" style="display:flex; flex-wrap:wrap; justify-content:center; gap:14px; margin-top:32px;">
          <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) ); ?>" class="btn btn--primary">
            <span>Xem chi tiết ý nghĩa chứng nhận</span>
            <span class="btn__icon-circle" aria-hidden="true">→</span>
          </a>
          <a href="<?php echo esc_url( miwako_page_url( 'thuat-ngu' ) ); ?>" class="btn btn--sunny">
            <span>Khám phá từ điển thuật ngữ</span>
            <span class="btn__icon-circle" aria-hidden="true">→</span>
          </a>
        </div>
      </div>
    </section>

    <!-- 09. STRUCTURED CATEGORY HUB FOR GOOGLE SITELINKS & SITE ARCHITECTURE -->
    <section id="chuyen-muc" class="section section--natural" aria-labelledby="category-hub-heading">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--sky">MIWAKO VIỆT NAM — CHUYÊN TRANG CHÍNH THỨC</span>
          <h2 id="category-hub-heading">TRUNG TÂM THÔNG TIN CHÍNH THỨC MIWAKO VIỆT NAM</h2>
          <p class="text-body-lg">
            <strong>Miwako Việt Nam</strong> là cổng thông tin thương hiệu chính thức của <strong>Miwako</strong> tại thị trường Việt Nam — cung cấp hồ sơ công bố, chứng nhận quốc tế, câu chuyện hạt mầm hữu cơ và kiến thức khoa học dinh dưỡng cho trẻ nhỏ.
          </p>
        </div>

        <nav class="category-hub-grid reveal" aria-label="Danh mục chuyên trang chính thức Miwako Việt Nam">
          <a href="<?php echo esc_url( miwako_page_url( 'miwako' ) ); ?>" class="category-hub-card">
            <div>
              <span class="category-hub-card__tag">DÒNG SẢN PHẨM</span>
              <h3 class="category-hub-card__title" style="margin-top:10px;">DINH DƯỠNG HỮU CƠ MIWAKO</h3>
              <p class="category-hub-card__desc" style="margin-top:8px;">
                Dinh dưỡng hạt mầm hữu cơ thanh mát từ hạt diêm mạch, hạt kê và gạo lứt giàu GABA dành cho bé từ 12 tháng tuổi và cả gia đình.
              </p>
            </div>
            <span class="category-hub-card__cta">Xem chuyên trang Miwako →</span>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'miwako-a-plus' ) ); ?>" class="category-hub-card">
            <div>
              <span class="category-hub-card__tag category-hub-card__tag--sunny">DÒNG SẢN PHẨM CHUYÊN BIỆT</span>
              <h3 class="category-hub-card__title" style="margin-top:10px;">DINH DƯỠNG CÔNG THỨC HỮU CƠ MIWAKO A+</h3>
              <p class="category-hub-card__desc" style="margin-top:8px;">
                Dinh dưỡng công thức hữu cơ chuyên biệt cho trẻ 1 – 6 tuổi, bổ sung 22 vitamin, khoáng chất, Choline và chất xơ FOS.
              </p>
            </div>
            <span class="category-hub-card__cta">Xem chuyên trang Miwako A+ →</span>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'cau-chuyen-thuong-hieu' ) ); ?>" class="category-hub-card">
            <div>
              <span class="category-hub-card__tag category-hub-card__tag--green">CÂU CHUYỆN SẢN PHẨM</span>
              <h3 class="category-hub-card__title" style="margin-top:10px;">CÂU CHUYỆN THƯƠNG HIỆU &amp; HẠT MẦM</h3>
              <p class="category-hub-card__desc" style="margin-top:8px;">
                Hành trình nghiên cứu từ Dale &amp; Cecil (Malaysia) và công nghệ ủ nảy mầm sinh học đánh thức dưỡng chất từ 4 loại hạt vàng hữu cơ.
              </p>
            </div>
            <span class="category-hub-card__cta">Khám phá câu chuyện sản phẩm →</span>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'dinh-duong' ) ); ?>" class="category-hub-card">
            <div>
              <span class="category-hub-card__tag">KIẾN THỨC KHOA HỌC</span>
              <h3 class="category-hub-card__title" style="margin-top:10px;">CHUYÊN MỤC DINH DƯỠNG CHO BÉ</h3>
              <p class="category-hub-card__desc" style="margin-top:8px;">
                Cẩm nang dinh dưỡng thực vật, giải pháp cho trẻ dị ứng đạm sữa bò (CMPA), bất dung nạp Lactose và phát triển trí não toàn diện.
              </p>
            </div>
            <span class="category-hub-card__cta">Đọc chuyên mục dinh dưỡng →</span>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) ); ?>" class="category-hub-card">
            <div>
              <span class="category-hub-card__tag category-hub-card__tag--green">CHẤT LƯỢNG QUỐC TẾ</span>
              <h3 class="category-hub-card__title" style="margin-top:10px;">CHỨNG NHẬN &amp; GIẢI THƯỞNG</h3>
              <p class="category-hub-card__desc" style="margin-top:8px;">
                Giải mã chi tiết chứng nhận hữu cơ USDA Hoa Kỳ, chuẩn thực hành sản xuất tốt GMP, giải thưởng Super Health Brand và chuẩn 6 KHÔNG.
              </p>
            </div>
            <span class="category-hub-card__cta">Xem chứng nhận &amp; giải thưởng →</span>
          </a>

          <a href="<?php echo esc_url( miwako_page_url( 'thuat-ngu' ) ); ?>" class="category-hub-card">
            <div>
              <span class="category-hub-card__tag category-hub-card__tag--sunny">TỪ ĐIỂN &amp; HỒ SƠ</span>
              <h3 class="category-hub-card__title" style="margin-top:10px;">TỪ ĐIỂN THUẬT NGỮ DINH DƯỠNG</h3>
              <p class="category-hub-card__desc" style="margin-top:8px;">
                Tra cứu nhanh các khái niệm khoa học dinh dưỡng: GABA tự nhiên, Choline, Omega-3 ALA, Prebiotic FOS/Inulin, CMPA và Non-GMO.
              </p>
            </div>
            <span class="category-hub-card__cta">Tra cứu từ điển thuật ngữ →</span>
          </a>
        </nav>
      </div>
    </section>
  </main>
<?php
get_footer();
