<?php
/**
 * Header template for Miwako Vietnam Theme
 *
 * @package Miwako_Vietnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_home        = is_front_page() || is_home();
$is_miwako      = is_page( 'miwako' );
$is_miwako_ap   = is_page( 'miwako-a-plus' );
$is_prod_group  = $is_miwako || $is_miwako_ap;
$is_story       = is_page( 'cau-chuyen-thuong-hieu' );
$is_cert        = is_page( 'chung-nhan' );
$is_glossary    = is_page( 'thuat-ngu' );
$is_feedback    = is_page( 'danh-gia' );
$is_know_group  = $is_cert || $is_glossary || $is_feedback;
$is_nutrition   = is_page( 'dinh-duong' );
$is_contact     = is_page( 'dat-lich' );
$theme_uri      = trailingslashit( get_template_directory_uri() );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-M2BYDFM8RY"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'G-M2BYDFM8RY');
	</script>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="application-name" content="Miwako Việt Nam">
	<meta name="apple-mobile-web-app-title" content="Miwako Việt Nam">
	<meta name="theme-color" content="#1E6FA8">

	<!-- Google Search SERP-Compliant Square Favicon Suite -->
	<link rel="icon" href="<?php echo esc_url( $theme_uri . 'favicon.ico?v=miwako2026' ); ?>" sizes="48x48">
	<link rel="icon" type="image/png" sizes="48x48" href="<?php echo esc_url( $theme_uri . 'favicon-48x48.png?v=miwako2026' ); ?>">
	<link rel="icon" type="image/png" sizes="96x96" href="<?php echo esc_url( $theme_uri . 'favicon-96x96.png?v=miwako2026' ); ?>">
	<link rel="icon" type="image/png" sizes="144x144" href="<?php echo esc_url( $theme_uri . 'favicon-144x144.png?v=miwako2026' ); ?>">
	<link rel="icon" type="image/png" sizes="192x192" href="<?php echo esc_url( $theme_uri . 'favicon-192x192.png?v=miwako2026' ); ?>">
	<link rel="icon" type="image/png" sizes="512x512" href="<?php echo esc_url( $theme_uri . 'favicon-512x512.png?v=miwako2026' ); ?>">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( $theme_uri . 'apple-touch-icon.png?v=miwako2026' ); ?>">
	<link rel="manifest" href="<?php echo esc_url( $theme_uri . 'site.webmanifest?v=miwako2026' ); ?>">

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="preconnect" href="https://www.googletagmanager.com">
	<link rel="preconnect" href="https://www.google-analytics.com">
	<link rel="preload" href="<?php echo esc_url( miwako_asset_url( 'fonts/fz-dom-casual.otf?v=20261023v22' ) ); ?>" as="font" type="font/otf" crossorigin>

	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="site-header-mount">
	<header class="site-header" id="site-header" role="banner">
		<div class="site-header__shell">
			<div class="site-header__inner">
				<div class="site-header__left">
					<button type="button" class="nav-toggle" id="nav-toggle" aria-label="Mở menu điều hướng" aria-expanded="false">
						<span class="nav-toggle__bar"></span>
						<span class="nav-toggle__bar"></span>
					</button>

					<nav class="site-nav" id="site-nav" aria-label="Chuyên mục chính" itemscope itemtype="https://schema.org/SiteNavigationElement">
						<div class="nav-dropdown" data-nav-dropdown>
							<button type="button" class="site-nav__link site-nav__trigger site-nav__trigger--mega <?php echo $is_prod_group ? 'is-active' : ''; ?>" aria-expanded="false" data-nav-trigger>
								<svg class="nav-grid-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
									<rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
									<rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
									<rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
								</svg>
								<span>Sản phẩm</span>
								<svg class="nav-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<polyline points="6 9 12 15 18 9"></polyline>
								</svg>
							</button>

							<div class="nav-dropdown__panel nav-dropdown__panel--mega" data-nav-panel>
								<div class="mega-menu__layout">
									<div class="mega-menu__products">
										<div class="mega-menu__heading">BỘ ĐÔI DINH DƯỠNG HẠT MẦM HỮU CƠ</div>
										<div class="nav-product-grid">
											<a href="<?php echo esc_url( miwako_page_url( 'miwako' ) ); ?>" itemprop="url" class="nav-product-card nav-product-card--sky <?php echo $is_miwako ? 'is-current' : ''; ?>">
												<div class="nav-product-card__thumb">
													<img src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako.webp' ) ); ?>" alt="Dinh dưỡng hữu cơ Miwako" width="92" height="96" loading="lazy">
												</div>
												<div class="nav-product-card__info">
													<span class="nav-product-card__badge">TỪ 12 THÁNG &amp; GIA ĐÌNH</span>
													<strong itemprop="name">Dinh dưỡng hữu cơ Miwako</strong>
													<p>Dinh dưỡng hạt mầm hữu cơ thanh mát mỗi ngày</p>
												</div>
											</a>

											<a href="<?php echo esc_url( miwako_page_url( 'miwako-a-plus' ) ); ?>" itemprop="url" class="nav-product-card nav-product-card--sunny <?php echo $is_miwako_ap ? 'is-current' : ''; ?>">
												<div class="nav-product-card__thumb">
													<img src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako-a-plus.webp' ) ); ?>" alt="Dinh dưỡng công thức hữu cơ Miwako A+" width="92" height="96" loading="lazy">
												</div>
												<div class="nav-product-card__info">
													<span class="nav-product-card__badge nav-product-card__badge--sunny">CHUYÊN BIỆT 1 – 6 TUỔI</span>
													<strong itemprop="name">Dinh dưỡng công thức hữu cơ Miwako A+</strong>
													<p>Tăng cường 22 vitamin, khoáng chất &amp; Choline</p>
												</div>
											</a>
										</div>
									</div>

									<div class="mega-menu__directory">
										<div class="mega-menu__heading">CHUYÊN MỤC THƯƠNG HIỆU</div>
										<div class="mega-menu__links">
											<a href="<?php echo esc_url( miwako_page_url( 'cau-chuyen-thuong-hieu' ) ); ?>" itemprop="url" class="nav-menu-item <?php echo $is_story ? 'is-current' : ''; ?>">
												<span class="nav-menu-item__dot nav-menu-item__dot--green"></span>
												<div>
													<strong itemprop="name">Câu chuyện sản phẩm &amp; Hạt hữu cơ</strong>
													<p>Diêm mạch, hạt kê &amp; gạo lứt nảy mầm GABA</p>
												</div>
											</a>
											<a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) ); ?>" itemprop="url" class="nav-menu-item <?php echo $is_cert ? 'is-current' : ''; ?>">
												<span class="nav-menu-item__dot nav-menu-item__dot--sky"></span>
												<div>
													<strong itemprop="name">Chứng nhận Quốc tế &amp; Giải thưởng</strong>
													<p>USDA Organic, GMP &amp; chuẩn 6 không</p>
												</div>
											</a>
											<a href="<?php echo esc_url( miwako_page_url( 'thuat-ngu' ) ); ?>" itemprop="url" class="nav-menu-item <?php echo $is_glossary ? 'is-current' : ''; ?>">
												<span class="nav-menu-item__dot nav-menu-item__dot--sunny"></span>
												<div>
													<strong itemprop="name">Từ điển thuật ngữ dinh dưỡng</strong>
													<p>Giải mã GABA, Choline, FOS, CMPA, Lactose</p>
												</div>
											</a>
											<a href="<?php echo esc_url( miwako_page_url( 'danh-gia' ) ); ?>" itemprop="url" class="nav-menu-item <?php echo $is_feedback ? 'is-current' : ''; ?>">
												<span class="nav-menu-item__dot nav-menu-item__dot--sunny"></span>
												<div>
													<strong itemprop="name">Đánh giá khách hàng</strong>
													<p>Đánh giá sản phẩm, dịch vụ mua hàng &amp; gửi ảnh/tệp</p>
												</div>
											</a>
											<a href="<?php echo esc_url( miwako_page_url( 'dat-lich' ) ); ?>" itemprop="url" class="nav-menu-item <?php echo $is_contact ? 'is-current' : ''; ?>">
												<span class="nav-menu-item__dot nav-menu-item__dot--green"></span>
												<div>
													<strong itemprop="name">Hồ sơ công bố &amp; Liên hệ</strong>
													<p>SĐT: 0987 761 161 • Email, Fanpage &amp; bản công bố</p>
												</div>
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>

						<a href="<?php echo esc_url( miwako_page_url( 'cau-chuyen-thuong-hieu' ) ); ?>" itemprop="url" class="site-nav__link <?php echo $is_story ? 'is-active' : ''; ?>"><span itemprop="name">Câu chuyện sản phẩm</span></a>

						<div class="nav-dropdown" data-nav-dropdown>
							<button type="button" class="site-nav__link site-nav__trigger <?php echo $is_know_group ? 'is-active' : ''; ?>" aria-expanded="false" data-nav-trigger>
								<span>Chứng nhận</span>
								<svg class="nav-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<polyline points="6 9 12 15 18 9"></polyline>
								</svg>
							</button>
							<div class="nav-dropdown__panel nav-dropdown__panel--links" data-nav-panel>
								<a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) ); ?>" class="nav-menu-item <?php echo $is_cert ? 'is-current' : ''; ?>">
									<span class="nav-menu-item__dot nav-menu-item__dot--green"></span>
									<div>
										<strong>Chứng nhận &amp; Giải thưởng</strong>
										<p>USDA Organic, GMP &amp; chuẩn 6 không</p>
									</div>
								</a>
								<a href="<?php echo esc_url( miwako_page_url( 'thuat-ngu' ) ); ?>" class="nav-menu-item <?php echo $is_glossary ? 'is-current' : ''; ?>">
									<span class="nav-menu-item__dot nav-menu-item__dot--sky"></span>
									<div>
										<strong>Từ điển thuật ngữ</strong>
										<p>Giải mã GABA, Choline, FOS, Lactose</p>
									</div>
								</a>
								<a href="<?php echo esc_url( miwako_page_url( 'danh-gia' ) ); ?>" class="nav-menu-item <?php echo $is_feedback ? 'is-current' : ''; ?>">
									<span class="nav-menu-item__dot nav-menu-item__dot--sunny"></span>
									<div>
										<strong>Đánh giá khách hàng</strong>
										<p>Đánh giá sản phẩm, mua hàng &amp; gửi phản hồi</p>
									</div>
								</a>
								<a href="<?php echo esc_url( miwako_page_url( 'dat-lich' ) ); ?>" class="nav-menu-item <?php echo $is_contact ? 'is-current' : ''; ?>">
									<span class="nav-menu-item__dot nav-menu-item__dot--sunny"></span>
									<div>
										<strong>Hồ sơ công bố &amp; Liên hệ</strong>
										<p>SĐT: 0987 761 161 • Email, Fanpage &amp; bản công bố</p>
									</div>
								</a>
							</div>
						</div>

						<a href="<?php echo esc_url( miwako_page_url( 'dinh-duong' ) ); ?>" itemprop="url" class="site-nav__link <?php echo $is_nutrition ? 'is-active' : ''; ?>"><span itemprop="name">Dinh dưỡng</span></a>
					</nav>
				</div>

				<div class="site-header__center">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo <?php echo $is_home ? 'is-home' : ''; ?>" aria-label="Trang chủ Miwako Việt Nam">
						<img src="<?php echo esc_url( miwako_asset_url( 'images/logos/logo-miwako-pastel.webp?v=20261023v22' ) ); ?>" alt="MIWAKO Việt Nam" width="192" height="54" fetchpriority="high" decoding="async">
					</a>
				</div>

				<div class="site-header__actions">
					<div class="header-socials" aria-label="Kênh kết nối mạng xã hội Miwako">
						<a href="https://www.facebook.com/miwakovietnam.official/" target="_blank" rel="noopener" class="header-social-link" aria-label="Facebook Miwako Việt Nam" title="Facebook Miwako Việt Nam">
							<img src="<?php echo esc_url( miwako_asset_url( 'images/icons/social-facebook.webp?v=20261023v22' ) ); ?>" alt="Facebook Miwako Việt Nam" width="30" height="30" decoding="async">
						</a>
						<a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="header-social-link" aria-label="Cộng đồng Zalo tư vấn dinh dưỡng" title="Zalo Miwako Việt Nam">
							<img src="<?php echo esc_url( miwako_asset_url( 'images/icons/social-zalo.webp?v=20261023v22' ) ); ?>" alt="Zalo Miwako Việt Nam" width="30" height="30" decoding="async">
						</a>
						<a href="mailto:Cskh.miwako@gmail.com" class="header-social-link" aria-label="Gửi email cho Miwako Việt Nam" title="Email: Cskh.miwako@gmail.com">
							<img src="<?php echo esc_url( miwako_asset_url( 'images/icons/social-email.webp?v=20261023v22' ) ); ?>" alt="Email Miwako Việt Nam" width="30" height="30" decoding="async">
						</a>
					</div>

					<a href="<?php echo esc_url( miwako_page_url( 'dat-lich' ) ); ?>" class="header-cta-pill">
						<span>Liên hệ tư vấn</span>
						<span class="header-cta-pill__icon" aria-hidden="true">
							<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
								<line x1="7" y1="17" x2="17" y2="7"></line>
								<polyline points="7 7 17 7 17 17"></polyline>
							</svg>
						</span>
					</a>
				</div>
			</div>

			<div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
				<div class="mobile-drawer__products">
					<a href="<?php echo esc_url( miwako_page_url( 'miwako' ) ); ?>" class="mobile-product-pill mobile-product-pill--sky">
						<img src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako.webp' ) ); ?>" alt="Dinh dưỡng hữu cơ Miwako" width="52" height="56" loading="lazy">
						<div>
							<strong>MIWAKO</strong>
							<span>Dinh dưỡng hữu cơ</span>
						</div>
					</a>
					<a href="<?php echo esc_url( miwako_page_url( 'miwako-a-plus' ) ); ?>" class="mobile-product-pill mobile-product-pill--sunny">
						<img src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako-a-plus.webp' ) ); ?>" alt="Dinh dưỡng công thức hữu cơ Miwako A+" width="52" height="56" loading="lazy">
						<div>
							<strong>MIWAKO A+</strong>
							<span>Công thức 1 – 6 tuổi</span>
						</div>
					</a>
				</div>

				<div class="mobile-drawer__links">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-drawer__link <?php echo $is_home ? 'is-active' : ''; ?>">Trang chủ</a>
					<a href="<?php echo esc_url( miwako_page_url( 'cau-chuyen-thuong-hieu' ) ); ?>" class="mobile-drawer__link <?php echo $is_story ? 'is-active' : ''; ?>">Câu chuyện sản phẩm &amp; Hạt hữu cơ</a>
					<a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) ); ?>" class="mobile-drawer__link <?php echo $is_cert ? 'is-active' : ''; ?>">Chứng nhận Quốc tế &amp; Giải thưởng</a>
					<a href="<?php echo esc_url( miwako_page_url( 'thuat-ngu' ) ); ?>" class="mobile-drawer__link <?php echo $is_glossary ? 'is-active' : ''; ?>">Từ điển thuật ngữ dinh dưỡng</a>
					<a href="<?php echo esc_url( miwako_page_url( 'dinh-duong' ) ); ?>" class="mobile-drawer__link <?php echo $is_nutrition ? 'is-active' : ''; ?>">Chuyên mục bài viết dinh dưỡng</a>
					<a href="<?php echo esc_url( miwako_page_url( 'danh-gia' ) ); ?>" class="mobile-drawer__link <?php echo $is_feedback ? 'is-active' : ''; ?>">Đánh giá &amp; Feedback khách hàng</a>
					<a href="<?php echo esc_url( miwako_page_url( 'dat-lich' ) ); ?>" class="mobile-drawer__link <?php echo $is_contact ? 'is-active' : ''; ?>">Liên hệ tư vấn &amp; Thông tin công bố</a>
				</div>

				<div class="mobile-drawer__footer">
					<a href="tel:0987761161" class="btn btn--sunny" style="width:100%; margin-bottom:10px;">
						<span>📞 SĐT tư vấn mua hàng: 0987 761 161</span>
					</a>
					<a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="btn btn--primary" style="width:100%;">
						<span>Tư vấn online trực tiếp (Zalo)</span>
						<span class="btn__icon-circle" aria-hidden="true">↗</span>
					</a>
				</div>
			</div>
		</div>
	</header>
</div>
