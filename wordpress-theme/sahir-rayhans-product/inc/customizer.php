<?php
/**
 * Customizer options so the owner can edit the landing page text and CTA links
 * without touching code: Appearance > Customize > Landing Page.
 *
 * @package sahir-rayhans
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sr_customize_register( $wp_customize ) {

	$wp_customize->add_section( 'sr_landing', array(
		'title'    => __( 'Landing Page', 'sahir-rayhans' ),
		'priority' => 30,
	) );

	$fields = array(
		'brand_name'   => array( 'Brand name', 'Sahir RayhanS Product', 'text' ),
		'brand_tag'    => array( 'Brand tagline (small, under name)', 'Crafted with care', 'text' ),
		'hero_badge'   => array( 'Hero badge text', 'New collection is live, limited first batch', 'text' ),
		'hero_title'   => array( 'Hero headline (wrap words in *stars* to highlight)', 'Meet the product that makes *every day* feel effortless.', 'textarea' ),
		'hero_sub'     => array( 'Hero sub headline', 'Sahir RayhanS Product brings premium craft, honest pricing and fast delivery together, so you get something you will actually love using.', 'textarea' ),
		'cta_label'    => array( 'Main CTA button label', 'Get Yours Today', 'text' ),
		'cta_url'      => array( 'Main CTA button link (order page, WhatsApp, checkout...)', '#pricing', 'text' ),
		'cta2_label'   => array( 'Second button label', 'See how it works', 'text' ),
		'cta2_url'     => array( 'Second button link', '#how', 'text' ),
		'final_title'  => array( 'Final CTA headline (use *stars* to highlight)', 'Ready to make it *yours?*', 'text' ),
		'final_sub'    => array( 'Final CTA sub text', 'Join thousands of happy customers. Order today and get free delivery plus a 30-day money-back promise.', 'textarea' ),
		'currency'     => array( 'Currency symbol for pricing', '$', 'text' ),
		'contact_mail' => array( 'Contact email', 'hello@example.com', 'text' ),
		'contact_tel'  => array( 'Phone / WhatsApp (optional)', '', 'text' ),
		'facebook'     => array( 'Facebook URL (optional)', '', 'url' ),
		'instagram'    => array( 'Instagram URL (optional)', '', 'url' ),
		'youtube'      => array( 'YouTube URL (optional)', '', 'url' ),
	);

	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $f[1],
			'sanitize_callback' => ( 'textarea' === $f[2] ) ? 'sanitize_textarea_field' : ( 'url' === $f[2] ? 'esc_url_raw' : 'sanitize_text_field' ),
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => __( $f[0], 'sahir-rayhans' ), // phpcs:ignore
			'section' => 'sr_landing',
			'type'    => $f[2],
		) );
	}
}
add_action( 'customize_register', 'sr_customize_register' );
