<?php
/**
 * Footer template for Miwako Vietnam Theme
 *
 * @package Miwako_Vietnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div id="site-footer-mount">
	<footer class="site-footer" role="contentinfo">
		<div class="container">
			<div class="site-footer__grid">
				<div class="site-footer__brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="Miwako Việt Nam">
						<img src="<?php echo esc_url( miwako_asset_url( 'images/logos/logo-miwako-pastel.webp?v=20261023v22' ) ); ?>" alt="MIWAKO Việt Nam" width="164" height="46" loading="lazy" decoding="async">
					</a>
					<p>
						<strong>Miwako Việt Nam</strong> — Chuyên trang thông tin thương hiệu chính thức của Miwako tại Việt Nam.
					</p>
					<div style="display:flex; gap:10px; margin-top:16px; align-items:center;">
						<a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#usda-organic' ); ?>" aria-label="Chứng nhận USDA Organic">
							<img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-usda-organic.webp?v=20261023v22' ) ); ?>" alt="USDA Organic" width="44" height="44" loading="lazy">
						</a>
						<a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#gmp-certified' ); ?>" aria-label="Chứng nhận GMP">
							<img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-gmp-certified.webp?v=20261023v22' ) ); ?>" alt="GMP Certified" width="44" height="44" loading="lazy">
						</a>
						<a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#super-health-brand' ); ?>" aria-label="Giải thưởng Asia Pacific Super Health Brand">
							<img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-health-brand.webp?v=20261023v22' ) ); ?>" alt="Super Health Brand" width="44" height="44" loading="lazy">
						</a>
					</div>
				</div>

				<nav aria-label="Liên hệ">
					<h3 class="site-footer__title">Liên hệ</h3>
					<div class="site-footer__contact">
						<a href="tel:0869858268" class="site-footer__phone">0869 858 268</a>
						<p class="site-footer__phone-sub">Hotline Miwako Việt Nam</p>
						<a href="mailto:Cskh.miwako@gmail.com" class="site-footer__email">Cskh.miwako@gmail.com</a>

						<div class="site-footer__info-item">
							<strong>Địa chỉ</strong>
							<span>489 Hoàng Quốc Việt</span>
						</div>
						<div class="site-footer__info-item">
							<strong>Đơn vị nhập khẩu</strong>
							<span>Công Ty TNHH thực phẩm NP</span>
						</div>
						<div class="site-footer__info-item">
							<strong>Đơn vị sản xuất</strong>
							<span>Công ty Omega Malaysia</span>
						</div>
					</div>
				</nav>
			</div>

			<div class="site-footer__bottom">
				<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> MIWAKO Việt Nam. Chuyên trang thông tin thương hiệu chính thức.</p>
				<p>
					Dinh dưỡng hữu cơ &amp; dinh dưỡng công thức hữu cơ từ Dale &amp; Cecil (Malaysia) •
					<a href="<?php echo esc_url( miwako_page_url( 'chinh-sach-quyen-rieng-tu' ) ); ?>" style="text-decoration:underline;">Chính sách quyền riêng tư</a>
				</p>
			</div>
		</div>
		<div class="site-footer__watermark" aria-hidden="true">
			<span>MIWAKO</span>
		</div>
	</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
