<?php
/**
 * Header
 *
 * @package sahir-rayhans
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$brand = sr_opt( 'brand_name', 'Sahir RayhanS Product' );
$tag   = sr_opt( 'brand_tag', 'Crafted with care' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#08080c">
<script>document.documentElement.className+=' js';</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'sahir-rayhans' ); ?></a>
<div class="progress" id="progress" aria-hidden="true"></div>

<header class="site-header" id="header">
	<div class="wrap site-header__in">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $brand ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="brand__mark">SR</span>
				<span><?php echo esc_html( $brand ); ?><small><?php echo esc_html( $tag ); ?></small></span>
			<?php endif; ?>
		</a>

		<button class="burger" id="burger" aria-label="<?php esc_attr_e( 'Menu', 'sahir-rayhans' ); ?>" aria-expanded="false" aria-controls="nav">
			<span></span><span></span><span></span>
		</button>

		<nav class="nav" id="nav" aria-label="<?php esc_attr_e( 'Primary', 'sahir-rayhans' ); ?>">
			<a class="nav__link" href="<?php echo sr_anchor( 'features' ); ?>"><?php esc_html_e( 'Features', 'sahir-rayhans' ); ?></a>
			<a class="nav__link" href="<?php echo sr_anchor( 'how' ); ?>"><?php esc_html_e( 'How it works', 'sahir-rayhans' ); ?></a>
			<a class="nav__link" href="<?php echo sr_anchor( 'reviews' ); ?>"><?php esc_html_e( 'Reviews', 'sahir-rayhans' ); ?></a>
			<a class="nav__link" href="<?php echo sr_anchor( 'pricing' ); ?>"><?php esc_html_e( 'Pricing', 'sahir-rayhans' ); ?></a>
			<a class="nav__link" href="<?php echo sr_anchor( 'faq' ); ?>"><?php esc_html_e( 'FAQ', 'sahir-rayhans' ); ?></a>
			<span class="nav__cta"><a class="btn btn--primary btn--sm" data-magnetic href="<?php echo esc_url( sr_opt( 'cta_url', '#pricing' ) ); ?>"><?php echo esc_html( sr_opt( 'cta_label', 'Get Yours Today' ) ); ?></a></span>
		</nav>
	</div>
</header>

<main id="main">
