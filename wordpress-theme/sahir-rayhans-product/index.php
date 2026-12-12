<?php
/**
 * Fallback template (blog / archive / search).
 *
 * @package sahir-rayhans
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<div class="wrap page-wrap">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
				<div class="entry"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1><?php esc_html_e( 'Nothing found', 'sahir-rayhans' ); ?></h1>
		<p class="entry"><?php esc_html_e( 'Try going back to the home page.', 'sahir-rayhans' ); ?></p>
		<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back home', 'sahir-rayhans' ); ?></a>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
