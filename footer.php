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

				<nav aria-label="Chuyên mục sản phẩm">
					<h3 class="site-footer__title">DÒNG SẢN PHẨM</h3>
					<div class="site-footer__links">
						<a href="<?php echo esc_url( miwako_page_url( 'miwako' ) ); ?>">Dinh dưỡng hữu cơ Miwako</a>
						<a href="<?php echo esc_url( miwako_page_url( 'miwako-a-plus' ) ); ?>">Dinh dưỡng công thức hữu cơ Miwako A+</a>
						<a href="<?php echo esc_url( miwako_page_url( 'cau-chuyen-thuong-hieu' ) ); ?>">Câu chuyện sản phẩm &amp; Hạt hữu cơ</a>
					</div>
				</nav>

				<nav aria-label="Chuyên mục kiến thức & chứng nhận">
					<h3 class="site-footer__title">CHUYÊN MỤC &amp; CẨM NANG</h3>
					<div class="site-footer__links">
						<a href="<?php echo esc_url( miwako_page_url( 'dinh-duong' ) ); ?>">Chuyên mục Dinh dưỡng cho bé</a>
						<a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) ); ?>">Chứng nhận Quốc tế &amp; Giải thưởng</a>
						<a href="<?php echo esc_url( miwako_page_url( 'thuat-ngu' ) ); ?>">Từ điển thuật ngữ dinh dưỡng</a>
					</div>
				</nav>

				<nav aria-label="Liên hệ & kết nối">
					<h3 class="site-footer__title">LIÊN HỆ &amp; KẾT NỐI</h3>
					<div class="site-footer__links">
						<a href="<?php echo esc_url( miwako_page_url( 'dat-lich' ) ); ?>" style="font-weight:700; color:var(--color-text-primary);">Trang Liên hệ &amp; Thông tin công bố →</a>
						<a href="<?php echo esc_url( miwako_page_url( 'danh-gia' ) ); ?>" style="font-weight:700; color:var(--color-sky-blue-deep);">⭐ Đánh giá &amp; Gửi Feedback Miwako →</a>
						<a href="tel:0869858268" style="display:inline-flex; align-items:center; gap:8px; color:#7A4F08; font-weight:800;">
							<span>📞 Tư vấn mua hàng: 0869 858 268</span>
						</a>
						<a href="mailto:Cskh.miwako@gmail.com" style="display:inline-flex; align-items:center; gap:8px;">
							<img src="<?php echo esc_url( miwako_asset_url( 'images/icons/social-email.webp?v=20261023v22' ) ); ?>" alt="Email" width="22" height="22" loading="lazy">
							<span>Cskh.miwako@gmail.com</span>
						</a>
						<a href="https://www.facebook.com/miwakovietnam.official/" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; gap:8px;">
							<img src="<?php echo esc_url( miwako_asset_url( 'images/icons/social-facebook.webp?v=20261023v22' ) ); ?>" alt="Facebook" width="22" height="22" loading="lazy">
							<span>Facebook Miwako Việt Nam</span>
						</a>
						<a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; gap:8px; color:var(--color-sky-blue-deep); font-weight:700;">
							<img src="<?php echo esc_url( miwako_asset_url( 'images/icons/social-zalo.webp?v=20261023v22' ) ); ?>" alt="Zalo" width="22" height="22" loading="lazy">
							<span>Tư vấn online (Zalo) ↗</span>
						</a>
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
	</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
