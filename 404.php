<?php
/**
 * 404 template for Miwako Vietnam Theme
 *
 * @package Miwako_Vietnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="section" style="padding: 96px 0; text-align: center;">
	<div class="container">
		<h1 style="font-size: 3rem; margin-bottom: 16px;">404 — Không tìm thấy trang</h1>
		<p style="margin-bottom: 28px; color: var(--color-text-secondary);">
			Đường dẫn bạn truy cập không tồn tại hoặc đã được di chuyển.
		</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
			<span>Về trang chủ Miwako Việt Nam</span>
		</a>
	</div>
</main>
<?php
get_footer();
