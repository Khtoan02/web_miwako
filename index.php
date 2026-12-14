<?php
/**
 * Main fallback template for Miwako Vietnam Theme
 *
 * @package Miwako_Vietnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom: 40px;">
					<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p>Chưa có nội dung nào được đăng tải.</p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
