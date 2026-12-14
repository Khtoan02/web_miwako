<?php
/**
 * Template Name: Miwako Product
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
          <span class="seo-breadcrumb__current" aria-current="page">Dinh dưỡng hữu cơ Miwako</span>
        </li>
      </ol>
    </nav>
    <!-- PRODUCT HERO WITH INTERACTIVE 5-PHOTO STUDIO & LIFESTYLE SWITCHER -->
    <section class="hero" aria-labelledby="miwako-title">
      <div class="container hero__grid">
        <div class="hero__content reveal is-visible">
          <span class="eyebrow eyebrow--sky">TỪ 12 THÁNG TUỔI &amp; CẢ GIA ĐÌNH</span>
          <h1 id="miwako-title" class="hero__title">DINH DƯỠNG HỮU CƠ <span class="hero__title-highlight">MIWAKO</span></h1>
          <p class="hero__desc">
            Dinh dưỡng hạt mầm hữu cơ thanh mát từ hạt diêm mạch, hạt kê và gạo lứt nảy mầm giàu GABA.
          </p>

          <div class="hero__actions">
            <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="btn btn--primary">
              <span>Tư vấn online</span>
              <span class="btn__icon-circle" aria-hidden="true">↗</span>
            </a>
            <a href="https://drive.google.com/file/d/1uQc18biNd6Yfw6cq32k9QAtRF247rU5k/view" target="_blank" rel="noopener" class="btn btn--outline">
              <span>📄 Bản tự công bố sản phẩm (PDF)</span>
            </a>
          </div>

          <div class="hero__badge-strip">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-usda-organic.webp?v=20261023v22' ) ); ?>" alt="USDA Organic" width="42" height="42">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-dairy.webp?v=20261023v22' ) ); ?>" alt="Không đạm bò" width="42" height="42">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-lactose.webp?v=20261023v22' ) ); ?>" alt="Không Lactose" width="42" height="42">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-gluten.webp?v=20261023v22' ) ); ?>" alt="Không Gluten" width="42" height="42">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-soy.webp?v=20261023v22' ) ); ?>" alt="Không đậu nành" width="42" height="42">
          </div>
        </div>

        <!-- Interactive Studio + Visual Art Switcher (Uncropped contain) -->
        <div class="reveal is-visible" data-product-gallery>
          <div class="product-gallery-stage">
            <div class="product-gallery-stage__main">
              <img
                data-gallery-main
                src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako.webp' ) ); ?>"
                alt="Lon sản phẩm Miwako chính hãng"
                width="920"
                height="960"
                fetchpriority="high"
                decoding="async"
                style="object-fit: contain;"
              >
            </div>
            <div class="product-gallery-stage__thumbs" aria-label="Chọn góc nhìn sản phẩm và phong cách sống">
              <button type="button" class="product-gallery-thumb is-active" data-gallery-thumb="<?php echo esc_url( miwako_asset_url( 'images/products/miwako.webp' ) ); ?>" data-gallery-fit="contain" aria-label="Ảnh lon studio">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako.webp' ) ); ?>" alt="Lon Miwako studio" style="object-fit:contain;">
              </button>
              <button type="button" class="product-gallery-thumb" data-gallery-thumb="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-16.webp' ) ); ?>" data-gallery-fit="contain" aria-label="Mẹ và bé uống Miwako">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-16.webp' ) ); ?>" alt="Mẹ và bé">
              </button>
              <button type="button" class="product-gallery-thumb" data-gallery-thumb="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-21.webp' ) ); ?>" data-gallery-fit="contain" aria-label="Nghệ thuật ly dinh dưỡng hạt và muỗng gỗ">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-21.webp' ) ); ?>" alt="Nghệ thuật Miwako">
              </button>
              <button type="button" class="product-gallery-thumb" data-gallery-thumb="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-05.webp' ) ); ?>" data-gallery-fit="contain" aria-label="Rót dinh dưỡng hạt sánh mịn ngoài trời">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-05.webp' ) ); ?>" alt="Rót dinh dưỡng hạt sánh mịn">
              </button>
              <button type="button" class="product-gallery-thumb" data-gallery-thumb="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-19.webp' ) ); ?>" data-gallery-fit="contain" aria-label="Không gian gấu gỗ Bắc Cực">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-19.webp' ) ); ?>" alt="Miwako studio">
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- VISUAL MACRO INGREDIENTS SECTION -->
    <section class="section section--natural">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--green">TINH HOA NGUYÊN LIỆU THỰC VẬT</span>
          <h2>BỐN NGUỒN HẠT VÀNG TRONG MỖI LY MIWAKO</h2>
          <p class="text-body-lg">
            Không chứa đạm bò, không Lactose, không đậu nành — giữ trọn vị béo thanh, thơm dịu từ thiên nhiên hữu cơ.
          </p>
        </div>

        <div class="macro-grain-grid reveal" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
          <article class="macro-grain-card">
            <div class="macro-grain-card__inner">
              <div class="macro-grain-card__img">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-quinoa.webp?v=20261023v22' ) ); ?>" alt="Hạt diêm mạch hữu cơ" width="600" height="600" loading="lazy">
              </div>
              <div class="macro-grain-card__body">
                <h3>HẠT DIÊM MẠCH HỮU CƠ</h3>
                <p>Chứa trọn vẹn 9 axit amin thiết yếu giúp xây dựng hệ cơ và thể chất khỏe mạnh.</p>
              </div>
            </div>
          </article>

          <article class="macro-grain-card">
            <div class="macro-grain-card__inner">
              <div class="macro-grain-card__img">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-brown-rice.webp?v=20261023v22' ) ); ?>" alt="Gạo lứt hữu cơ nảy mầm" width="600" height="600" loading="lazy">
              </div>
              <div class="macro-grain-card__body">
                <h3>GẠO LỨT NẢY MẦM (GABA)</h3>
                <p>Hỗ trợ làm dịu hệ thần kinh, giúp bé ngủ sâu giấc và tăng khả năng tập trung.</p>
              </div>
            </div>
          </article>

          <article class="macro-grain-card">
            <div class="macro-grain-card__inner">
              <div class="macro-grain-card__img">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-millet.webp?v=20261023v22' ) ); ?>" alt="Hạt kê vàng hữu cơ" width="600" height="600" loading="lazy">
              </div>
              <div class="macro-grain-card__body">
                <h3>HẠT KÊ VÀNG HỮU CƠ</h3>
                <p>Giàu chất xơ tự nhiên và khoáng chất kiềm tính, vô cùng êm dịu với dạ dày của trẻ.</p>
              </div>
            </div>
          </article>

          <article class="macro-grain-card">
            <div class="macro-grain-card__inner">
              <div class="macro-grain-card__img">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-creamy-pour.webp?v=20261023v22' ) ); ?>" alt="Dinh dưỡng hạt sánh mịn cùng Omega-3" width="600" height="600" loading="lazy">
              </div>
              <div class="macro-grain-card__body">
                <h3>ĐẠM ĐẬU HÀ LAN &amp; HẠT LANH</h3>
                <p>Giàu Omega-3 thực vật (ALA) và chất xơ FOS nuôi dưỡng lợi khuẩn đường ruột.</p>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- MIWAKO COMPLETE FULL-WIDTH UNCROPPED GALLERY (ALL 21 PHOTOS) -->
    <section class="section section--white">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--sky">THƯ VIỆN ẢNH MIWAKO TOÀN DIỆN</span>
          <h2>HÀNH TRÌNH KHÔN LỚN NGẬP TRÀN ÁNH NẮNG</h2>
          <p class="text-body-lg">Trọn bộ 21 khoảnh khắc đời thường đáng yêu của gia đình cùng Miwako ở kích thước nguyên bản.</p>
        </div>

        <div class="bento-gallery reveal">
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-01.webp' ) ); ?>" data-lightbox-title="Khoảnh khắc dịu dàng của mẹ và bé bên ly dinh dưỡng hạt" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-01.webp' ) ); ?>" alt="Mẹ và bé cùng Miwako 01" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-02.webp' ) ); ?>" data-lightbox-title="Tình yêu thương ấm áp trong gia đình" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-02.webp' ) ); ?>" alt="Gia đình hạnh phúc 02" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-03.webp' ) ); ?>" data-lightbox-title="Vẻ đẹp thuần khiết của Miwako trong nắng sớm" data-lightbox-tag="KHÔNG GIAN MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-03.webp' ) ); ?>" alt="Miwako nắng sớm 03" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-04.webp' ) ); ?>" data-lightbox-title="Giỏ picnic mây đan cùng những ly dinh dưỡng hạt sánh mịn trên thảm cỏ" data-lightbox-tag="DÃ NGOẠI MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-04.webp' ) ); ?>" alt="Picnic ngoài trời 04" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-05.webp' ) ); ?>" data-lightbox-title="Dòng dinh dưỡng hạt sánh mịn tự nhiên" data-lightbox-tag="NGHỆ THUẬT HẠT">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-05.webp' ) ); ?>" alt="Rót dinh dưỡng hạt sánh mịn 05" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-06.webp' ) ); ?>" data-lightbox-title="Bữa sáng tràn đầy năng lượng của hai mẹ con" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-06.webp' ) ); ?>" alt="Mẹ và bé trai uống Miwako 06" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-07.webp' ) ); ?>" data-lightbox-title="Bố mẹ đồng hành cùng con trong những trò chơi lắp ghép trí tuệ" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-07.webp' ) ); ?>" alt="Bố và bé chơi xếp gỗ 07" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-08.webp' ) ); ?>" data-lightbox-title="Bàn tiệc dinh dưỡng thực vật hữu cơ" data-lightbox-tag="NGHỆ THUẬT HẠT">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-08.webp' ) ); ?>" alt="Bàn tiệc dinh dưỡng hạt 08" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-09.webp' ) ); ?>" data-lightbox-title="Bé yêu thích thú thưởng thức hương vị thanh ngọt tự nhiên" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-09.webp' ) ); ?>" alt="Bé uống Miwako 09" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-10.webp' ) ); ?>" data-lightbox-title="Mẹ chuẩn bị ly dinh dưỡng ấm áp cho con" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-10.webp' ) ); ?>" alt="Mẹ pha Miwako 10" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-11.webp' ) ); ?>" data-lightbox-title="Niềm vui khám phá thiên nhiên của bé" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-11.webp' ) ); ?>" alt="Bé vui chơi ngoài trời 11" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-12.webp' ) ); ?>" data-lightbox-title="Phút giây thư giãn êm đềm của hai mẹ con" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-12.webp' ) ); ?>" alt="Mẹ và bé thư giãn 12" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-13.webp' ) ); ?>" data-lightbox-title="Chuyến dã ngoại cuối tuần của gia đình" data-lightbox-tag="DÃ NGOẠI MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-13.webp' ) ); ?>" alt="Gia đình dã ngoại 13" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-14.webp' ) ); ?>" data-lightbox-title="Cả nhà cùng tận hưởng ngày cuối tuần nắng đẹp" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-14.webp' ) ); ?>" alt="Gia đình cuối tuần 14" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-15.webp' ) ); ?>" data-lightbox-title="Khoảnh khắc tuổi thơ hạnh phúc trên đôi vai vững chãi của bố" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-15.webp' ) ); ?>" alt="Bố công kênh bé 15" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-16.webp' ) ); ?>" data-lightbox-title="Bữa sáng ngập tràn tiếng cười của mẹ và bé" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-16.webp' ) ); ?>" alt="Mẹ và bé gái uống Miwako 16" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-17.webp' ) ); ?>" data-lightbox-title="Bữa điểm tâm gắn kết yêu thương" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-17.webp' ) ); ?>" alt="Bữa sáng gia đình 17" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-18.webp' ) ); ?>" data-lightbox-title="Giờ đọc sách ấm áp của bố mẹ và bé" data-lightbox-tag="GIA ĐÌNH MIWAKO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-18.webp' ) ); ?>" alt="Bố mẹ đọc sách cùng bé 18" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-19.webp' ) ); ?>" data-lightbox-title="Không gian tuổi thơ dịu lành" data-lightbox-tag="KHÔNG GIAN STUDIO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-19.webp' ) ); ?>" alt="Gấu gỗ Bắc Cực và Miwako 19" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-20.webp' ) ); ?>" data-lightbox-title="Không gian sáng tạo với sắc xanh bầu trời đặc trưng của Miwako" data-lightbox-tag="KHÔNG GIAN STUDIO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-20.webp' ) ); ?>" alt="Miwako studio 20" width="800" height="1200" loading="lazy">
            </div>
          </div>
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-21.webp' ) ); ?>" data-lightbox-title="Nhịp điệu dinh dưỡng từ hạt mầm" data-lightbox-tag="KHÔNG GIAN STUDIO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako/miwako-21.webp' ) ); ?>" alt="Ly dinh dưỡng hạt và muỗng gỗ 21" width="800" height="1200" loading="lazy">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- COMPARE & CONSULTATION SECTION -->
    <section id="tu-van-miwako" class="section section--sky-soft">
      <div class="container">
        <div class="authenticity-grid">
          <div class="authenticity-card reveal">
            <span class="eyebrow eyebrow--sky">HƯỚNG DẪN PHA CHUẨN VỊ</span>
            <h2 style="margin-bottom:14px;">3 BƯỚC PHA MIWAKO THƠM NGON SÁNH MỊN</h2>
            <div style="display:grid; gap:14px; margin-bottom:24px;">
              <div style="display:flex; gap:14px; align-items:center; background:#F5F9F4; padding:14px 18px; border-radius:20px;">
                <span style="width:38px;height:38px;border-radius:50%;background:var(--color-sky-blue);color:var(--color-text-primary);font-weight:800;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">1</span>
                <div>
                  <strong>Chuẩn bị 150ml – 180ml nước ấm (40°C – 45°C)</strong>
                  <p style="font-size:0.9rem;color:var(--color-text-secondary);">Nhiệt độ ấm vừa giúp bảo toàn trọn vẹn GABA và vitamin tự nhiên.</p>
                </div>
              </div>
              <div style="display:flex; gap:14px; align-items:center; background:#F5F9F4; padding:14px 18px; border-radius:20px;">
                <span style="width:38px;height:38px;border-radius:50%;background:var(--color-sunny-yellow);color:var(--color-text-primary);font-weight:800;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">2</span>
                <div>
                  <strong>Cho 2 – 3 muỗng gạt ngang bột Miwako</strong>
                  <p style="font-size:0.9rem;color:var(--color-text-secondary);">Sử dụng muỗng lường có sẵn trong lon để đúng tỷ lệ chuẩn.</p>
                </div>
              </div>
              <div style="display:flex; gap:14px; align-items:center; background:#F5F9F4; padding:14px 18px; border-radius:20px;">
                <span style="width:38px;height:38px;border-radius:50%;background:var(--color-organic-green);color:var(--color-text-primary);font-weight:800;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">3</span>
                <div>
                  <strong>Khuấy nhẹ đều tay và thưởng thức</strong>
                  <p style="font-size:0.9rem;color:var(--color-text-secondary);">Có thể kết hợp cùng trái cây nghiền cho bữa phụ của bé thêm hấp dẫn.</p>
                </div>
              </div>
            </div>

            <div style="padding:18px 20px; border-radius:22px; background:var(--grad-sunny-world); display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
              <div>
                <span class="caption">Bé từ 1–6 tuổi cần bổ sung thêm 22 vitamin &amp; Choline?</span>
                <h3 style="font-size:1.15rem;">KHÁM PHÁ DINH DƯỠNG CÔNG THỨC HỮU CƠ MIWAKO A+</h3>
              </div>
              <a href="<?php echo esc_url( miwako_page_url( 'miwako-a-plus' ) ); ?>" class="btn btn--sunny">
                <span>Xem Miwako A+</span>
                <span class="btn__icon-circle" aria-hidden="true">→</span>
              </a>
            </div>
          </div>

          <div class="authenticity-card reveal" style="display:flex; flex-direction:column; justify-content:space-between;">
            <div>
              <span class="eyebrow eyebrow--green">BẢO CHỨNG CHÍNH HÃNG</span>
              <h3 style="font-size:1.5rem; margin-bottom:10px;">CHỨNG NHẬN QUỐC TẾ &amp; HỒ SƠ TỰ CÔNG BỐ</h3>
              <p style="color:var(--color-text-secondary); margin-bottom:20px;">
                <strong>Dinh dưỡng hữu cơ Miwako</strong> nhập khẩu chính ngạch từ Malaysia, đạt chuẩn hữu cơ USDA Hoa Kỳ, thực hành sản xuất tốt GMP và giải thưởng <em>Asia Pacific Super Health Brand</em>.
              </p>

              <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:12px; margin-bottom:20px; text-align:center;">
                <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#usda-organic' ); ?>" style="background:#F5F9F4; border-radius:20px; padding:16px 10px;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-usda-organic.webp?v=20261023v22' ) ); ?>" alt="USDA Organic" width="72" height="72" style="height:68px; width:auto; margin:0 auto 8px;">
                  <strong style="font-size:0.84rem; display:block;">USDA Organic</strong>
                  <span style="font-size:0.75rem; color:var(--color-text-secondary);">Hoa Kỳ</span>
                </a>
                <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#gmp-certified' ); ?>" style="background:#F5F9F4; border-radius:20px; padding:16px 10px;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-gmp-certified.webp?v=20261023v22' ) ); ?>" alt="GMP Certified" width="72" height="72" style="height:68px; width:auto; margin:0 auto 8px;">
                  <strong style="font-size:0.84rem; display:block;">GMP Certified</strong>
                  <span style="font-size:0.75rem; color:var(--color-text-secondary);">Bộ Y Tế Malaysia</span>
                </a>
                <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#super-health-brand' ); ?>" style="background:#F5F9F4; border-radius:20px; padding:16px 10px;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-health-brand.webp?v=20261023v22' ) ); ?>" alt="Super Health Brand" width="72" height="72" style="height:68px; width:auto; margin:0 auto 8px;">
                  <strong style="font-size:0.84rem; display:block;">Health Brand</strong>
                  <span style="font-size:0.75rem; color:var(--color-text-secondary);">Châu Á – TBD</span>
                </a>
              </div>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:12px;">
              <a href="https://drive.google.com/file/d/1uQc18biNd6Yfw6cq32k9QAtRF247rU5k/view" target="_blank" rel="noopener" class="btn btn--outline" style="flex:1;">
                <span>📄 Bản tự công bố Miwako</span>
              </a>
              <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="btn btn--sunny" style="flex:1;">
                <span>💬 Tư vấn online (Zalo)</span>
                <span class="btn__icon-circle" aria-hidden="true">↗</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php
get_footer();
