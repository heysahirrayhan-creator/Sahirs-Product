<?php
/**
 * Footer
 *
 * @package sahir-rayhans
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$brand = sr_opt( 'brand_name', 'Sahir RayhanS Product' );
$mail  = sr_opt( 'contact_mail', 'hello@example.com' );
$tel   = sr_opt( 'contact_tel', '' );
$fb    = sr_opt( 'facebook', '' );
$ig    = sr_opt( 'instagram', '' );
$yt    = sr_opt( 'youtube', '' );
?>
</main>

<div class="sticky-cta" id="stickyCta" aria-hidden="true">
	<span><?php echo esc_html( $brand ); ?></span>
	<a class="btn btn--primary btn--sm" href="<?php echo esc_url( sr_opt( 'cta_url', '#pricing' ) ); ?>" tabindex="-1"><?php echo esc_html( sr_opt( 'cta_label', 'Get Yours Today' ) ); ?> <?php echo sr_icon( 'arrow' ); // phpcs:ignore ?></a>
</div>

<footer class="site-footer">
	<div class="wrap">
		<div class="foot">
			<div>
				<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="brand__mark">SR</span>
					<span><?php echo esc_html( $brand ); ?></span>
				</a>
				<p><?php esc_html_e( 'Thoughtfully made products, delivered with care. Designed to look great and last.', 'sahir-rayhans' ); ?></p>
			</div>
			<div>
				<h4><?php esc_html_e( 'Explore', 'sahir-rayhans' ); ?></h4>
				<ul>
					<li><a href="<?php echo sr_anchor( 'features' ); ?>"><?php esc_html_e( 'Features', 'sahir-rayhans' ); ?></a></li>
					<li><a href="<?php echo sr_anchor( 'how' ); ?>"><?php esc_html_e( 'How it works', 'sahir-rayhans' ); ?></a></li>
					<li><a href="<?php echo sr_anchor( 'reviews' ); ?>"><?php esc_html_e( 'Reviews', 'sahir-rayhans' ); ?></a></li>
					<li><a href="<?php echo sr_anchor( 'pricing' ); ?>"><?php esc_html_e( 'Pricing', 'sahir-rayhans' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h4><?php esc_html_e( 'Contact', 'sahir-rayhans' ); ?></h4>
				<ul>
					<li><a href="mailto:<?php echo esc_attr( antispambot( $mail ) ); ?>"><?php echo esc_html( antispambot( $mail ) ); ?></a></li>
					<?php if ( $tel ) : ?>
						<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $tel ) ); ?>"><?php echo esc_html( $tel ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
			<div>
				<h4><?php esc_html_e( 'Follow', 'sahir-rayhans' ); ?></h4>
				<ul>
					<?php if ( $fb ) : ?><li><a href="<?php echo esc_url( $fb ); ?>" target="_blank" rel="noopener">Facebook</a></li><?php endif; ?>
					<?php if ( $ig ) : ?><li><a href="<?php echo esc_url( $ig ); ?>" target="_blank" rel="noopener">Instagram</a></li><?php endif; ?>
					<?php if ( $yt ) : ?><li><a href="<?php echo esc_url( $yt ); ?>" target="_blank" rel="noopener">YouTube</a></li><?php endif; ?>
					<?php if ( ! $fb && ! $ig && ! $yt ) : ?><li><span style="color:#6f6c78;font-size:14px"><?php esc_html_e( 'Add links in Customize', 'sahir-rayhans' ); ?></span></li><?php endif; ?>
				</ul>
			</div>
		</div>
		<div class="copy-row">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $brand ); ?>. <?php esc_html_e( 'All rights reserved.', 'sahir-rayhans' ); ?></span>
			<a href="#top"><?php esc_html_e( 'Back to top ↑', 'sahir-rayhans' ); ?></a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
