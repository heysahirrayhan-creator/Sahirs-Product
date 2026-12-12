<?php
/**
 * The landing page. Edit text from Appearance > Customize > Landing Page,
 * or change the copy below.
 *
 * @package sahir-rayhans
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$brand    = sr_opt( 'brand_name', 'Sahir RayhanS Product' );
$cta_url  = esc_url( sr_opt( 'cta_url', '#pricing' ) );
$cta_txt  = esc_html( sr_opt( 'cta_label', 'Get Yours Today' ) );
$cta2_url = esc_url( sr_opt( 'cta2_url', '#how' ) );
$cta2_txt = esc_html( sr_opt( 'cta2_label', 'See how it works' ) );
$cur      = esc_html( sr_opt( 'currency', '$' ) );
$mail     = sr_opt( 'contact_mail', 'hello@example.com' );
?>

<!-- ============ HERO ============ -->
<section class="hero" id="top">
	<div class="hero__bg" aria-hidden="true">
		<span class="blob blob--1"></span><span class="blob blob--2"></span><span class="blob blob--3"></span>
	</div>

	<div class="wrap hero__grid">
		<div class="hero__copy">
			<span class="badge" data-r><span class="dot"></span><?php echo esc_html( sr_opt( 'hero_badge', 'New collection is live, limited first batch' ) ); ?></span>

			<h1 data-split><?php echo sr_highlight( sr_opt( 'hero_title', 'Meet the product that makes *every day* feel effortless.' ) ); // phpcs:ignore ?></h1>

			<p class="lead" data-r style="--d:.35s"><?php echo esc_html( sr_opt( 'hero_sub', 'Sahir RayhanS Product brings premium craft, honest pricing and fast delivery together, so you get something you will actually love using.' ) ); ?></p>

			<div class="hero__cta" data-r style="--d:.5s">
				<a class="btn btn--primary btn--lg" data-magnetic href="<?php echo $cta_url; // phpcs:ignore ?>"><?php echo $cta_txt; // phpcs:ignore ?> <?php echo sr_icon( 'arrow' ); // phpcs:ignore ?></a>
				<a class="btn btn--ghost btn--lg" href="<?php echo $cta2_url; // phpcs:ignore ?>"><?php echo $cta2_txt; // phpcs:ignore ?></a>
			</div>

			<div class="proof" data-r style="--d:.65s">
				<div class="avatars" aria-hidden="true"><span>A</span><span>R</span><span>S</span><span>M</span></div>
				<p><span class="stars" aria-hidden="true">★★★★★</span> <strong>4.9/5</strong> from 12,000+ happy customers<br>Free delivery &middot; 30-day money-back promise</p>
			</div>
		</div>

		<div class="hero__visual" data-r="scale" style="--d:.3s">
			<div class="visual" id="visual">
				<div class="visual__stage" id="stage">
					<div class="ring ring--2"></div>
					<div class="ring"></div>
					<div class="orb"></div>
					<div class="panel panel--1"><b class="up">+38%</b><span>Repeat customers</span><div class="bars"><i></i><i></i><i></i><i></i><i></i></div></div>
					<div class="panel panel--2"><div class="ico"><?php echo sr_icon( 'bolt' ); // phpcs:ignore ?></div><div><b>2-day</b><span>Express delivery</span></div></div>
					<div class="panel panel--3"><div class="ico"><?php echo sr_icon( 'heart' ); // phpcs:ignore ?></div><div><b>4.9 ★</b><span>Loved by 12k+</span></div></div>
				</div>
			</div>
		</div>
	</div>

	<div class="marquee" aria-hidden="true">
		<div class="marquee__track">
			<?php
			$words = array( 'Premium Craft', 'Fast Delivery', 'Secure Checkout', 'Easy Returns', '24/7 Support', 'Eco Packaging', 'Made With Love' );
			for ( $i = 0; $i < 2; $i++ ) {
				foreach ( $words as $w ) {
					echo '<span>' . esc_html( $w ) . '</span>';
				}
			}
			?>
		</div>
	</div>
</section>

<!-- ============ FEATURES ============ -->
<section class="section" id="features">
	<div class="wrap">
		<div class="section__head" data-r>
			<span class="eyebrow">Why people choose us</span>
			<h2>Everything you want. <span class="grad">Nothing you don't.</span></h2>
			<p>Every detail of <?php echo esc_html( $brand ); ?> is designed around one idea: make your life simpler and your day a little better.</p>
		</div>

		<div class="bento">
			<article class="tile t-1" data-r data-tilt>
				<div class="ico"><?php echo sr_icon( 'spark' ); // phpcs:ignore ?></div>
				<div class="copy">
					<h3>Premium craft, in every detail</h3>
					<p>Quality materials and careful finishing, checked by hand before it ever leaves our hands. You can feel the difference the moment you open the box.</p>
				</div>
				<span class="big" aria-hidden="true"></span>
			</article>

			<article class="tile t-2" data-r style="--d:.1s" data-tilt>
				<div class="ico"><?php echo sr_icon( 'bolt' ); // phpcs:ignore ?></div>
				<h3>Lightning fast</h3>
				<p>Orders ship within 24 hours and arrive in as little as two days.</p>
			</article>

			<article class="tile t-3" data-r data-tilt>
				<div class="ico"><?php echo sr_icon( 'shield' ); // phpcs:ignore ?></div>
				<h3>Secure and protected</h3>
				<p>Safe checkout and a 30-day money-back promise, no questions asked.</p>
			</article>

			<article class="tile t-4" data-r style="--d:.1s" data-tilt>
				<div class="ico"><?php echo sr_icon( 'chat' ); // phpcs:ignore ?></div>
				<h3>Real human support</h3>
				<p>Questions? A friendly person replies fast, any day of the week.</p>
			</article>

			<article class="tile t-5" data-r style="--d:.2s" data-tilt>
				<div class="ico"><?php echo sr_icon( 'leaf' ); // phpcs:ignore ?></div>
				<h3>Kind to the planet</h3>
				<p>Recyclable packaging and responsibly sourced materials throughout.</p>
			</article>

			<article class="tile t-6" data-r data-tilt>
				<div>
					<div class="ico"><?php echo sr_icon( 'heart' ); // phpcs:ignore ?></div>
					<h3>Rated by people who actually use it</h3>
					<p>We measure what matters to you, and we keep improving it every single month.</p>
				</div>
				<div class="meter" data-meter>
					<div><b>Quality</b><i style="--w:98%"></i>98%</div>
					<div><b>Delivery</b><i style="--w:95%"></i>95%</div>
					<div><b>Support</b><i style="--w:97%"></i>97%</div>
					<div><b>Value</b><i style="--w:94%"></i>94%</div>
				</div>
			</article>
		</div>

		<div style="text-align:center;margin-top:56px" data-r>
			<a class="btn btn--primary btn--lg" data-magnetic href="<?php echo $cta_url; // phpcs:ignore ?>"><?php echo $cta_txt; // phpcs:ignore ?> <?php echo sr_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<!-- ============ HOW IT WORKS ============ -->
<section class="section" id="how" style="padding-top:20px">
	<div class="wrap">
		<div class="section__head section__head--center" data-r>
			<span class="eyebrow">Simple by design</span>
			<h2>From click to doorstep in <span class="grad">3 easy steps</span></h2>
			<p>No complicated forms. No surprises. Just a smooth path to getting what you want.</p>
		</div>
		<div class="steps">
			<div class="step" data-r>
				<div class="step__n">1</div>
				<h3>Choose your pack</h3>
				<p>Pick the option that fits you best. Not sure? Our Signature pack is the favorite.</p>
			</div>
			<div class="step" data-r style="--d:.15s">
				<div class="step__n">2</div>
				<h3>Order in a minute</h3>
				<p>Quick, secure checkout. Pay your way, and get instant confirmation.</p>
			</div>
			<div class="step" data-r style="--d:.3s">
				<div class="step__n">3</div>
				<h3>Enjoy at home</h3>
				<p>Delivered fast and beautifully packed. Love it, or return it within 30 days.</p>
			</div>
		</div>
	</div>
</section>

<!-- ============ STATS ============ -->
<section class="stats">
	<div class="wrap stats__grid">
		<div class="stat" data-r><b><span data-count="12000">0</span>+</b><span>Happy customers</span></div>
		<div class="stat" data-r style="--d:.1s"><b><span data-count="49" data-dec="1">0</span></b><span>Average rating out of 5</span></div>
		<div class="stat" data-r style="--d:.2s"><b><span data-count="98">0</span>%</b><span>Would recommend us</span></div>
		<div class="stat" data-r style="--d:.3s"><b><span data-count="24">0</span>h</b><span>Average dispatch time</span></div>
	</div>
</section>

<!-- ============ REVIEWS ============ -->
<section class="section" id="reviews">
	<div class="wrap">
		<div class="section__head section__head--center" data-r>
			<span class="eyebrow">Loved by customers</span>
			<h2>Don't take our word for it.</h2>
		</div>
		<div class="quotes">
			<figure class="quote" data-r>
				<div class="stars" aria-label="5 stars">★★★★★</div>
				<p>"The quality is honestly better than I expected. Packaging, delivery, everything felt premium. I've already ordered a second one for my brother."</p>
				<footer><span class="av">N</span><div><strong>Nusrat J.</strong><small>Verified buyer, Dhaka</small></div></footer>
			</figure>
			<figure class="quote" data-r style="--d:.12s">
				<div class="stars" aria-label="5 stars">★★★★★</div>
				<p>"Arrived in two days and works perfectly. Support answered my question in minutes. This is how every brand should treat people."</p>
				<footer><span class="av">T</span><div><strong>Tanvir H.</strong><small>Verified buyer, Chattogram</small></div></footer>
			</figure>
			<figure class="quote" data-r style="--d:.24s">
				<div class="stars" aria-label="5 stars">★★★★★</div>
				<p>"I was unsure at first, but the money-back promise made it risk-free. Now I recommend it to everyone I know. Worth every taka."</p>
				<footer><span class="av">R</span><div><strong>Rafiq A.</strong><small>Verified buyer, Sylhet</small></div></footer>
			</figure>
		</div>
	</div>
</section>

<!-- ============ PRICING ============ -->
<section class="section" id="pricing" style="padding-top:20px">
	<div class="wrap">
		<div class="section__head section__head--center" data-r>
			<span class="eyebrow">Simple pricing</span>
			<h2>Pick your pack. <span class="grad">Start today.</span></h2>
			<p>One-time price. Free delivery on every order. Cancel within 30 days for a full refund.</p>
		</div>

		<div class="plans">
			<div class="plan" data-r>
				<h3>Essential</h3>
				<p class="sub">A great way to try <?php echo esc_html( $brand ); ?>.</p>
				<div class="price"><sup><?php echo $cur; // phpcs:ignore ?></sup>29</div>
				<div class="price-note">one-time</div>
				<ul>
					<li>1 product, full quality</li>
					<li>Free standard delivery</li>
					<li>30-day money-back promise</li>
					<li>Email support</li>
				</ul>
				<a class="btn btn--ghost btn--block" href="<?php echo $cta_url; // phpcs:ignore ?>">Choose Essential</a>
			</div>

			<div class="plan plan--hot" data-r style="--d:.12s">
				<span class="flag">Most popular &middot; Save 25%</span>
				<h3>Signature</h3>
				<p class="sub">The favorite pack. Best value for most people.</p>
				<div class="price"><sup><?php echo $cur; // phpcs:ignore ?></sup>59</div>
				<div class="price-note">one-time &middot; <s style="opacity:.6"><?php echo $cur; // phpcs:ignore ?>79</s></div>
				<ul>
					<li>2 products + free gift</li>
					<li>Free express delivery (2 days)</li>
					<li>30-day money-back promise</li>
					<li>Priority chat support</li>
					<li>Premium gift packaging</li>
				</ul>
				<a class="btn btn--primary btn--block" data-magnetic href="<?php echo $cta_url; // phpcs:ignore ?>"><?php echo $cta_txt; // phpcs:ignore ?> <?php echo sr_icon( 'arrow' ); // phpcs:ignore ?></a>
			</div>

			<div class="plan" data-r style="--d:.24s">
				<h3>Collector</h3>
				<p class="sub">For families, gifting and real fans.</p>
				<div class="price"><sup><?php echo $cur; // phpcs:ignore ?></sup>129</div>
				<div class="price-note">one-time</div>
				<ul>
					<li>5 products + 2 free gifts</li>
					<li>Free express delivery</li>
					<li>30-day money-back promise</li>
					<li>Dedicated support line</li>
					<li>Early access to new releases</li>
				</ul>
				<a class="btn btn--ghost btn--block" href="<?php echo $cta_url; // phpcs:ignore ?>">Choose Collector</a>
			</div>
		</div>
		<p class="guarantee" data-r>🔒 Secure checkout &nbsp;·&nbsp; 30-day money-back promise &nbsp;·&nbsp; Free delivery</p>
	</div>
</section>

<!-- ============ FAQ ============ -->
<section class="section" id="faq" style="padding-top:20px">
	<div class="wrap">
		<div class="section__head section__head--center" data-r>
			<span class="eyebrow">Questions</span>
			<h2>Good to know before you order</h2>
		</div>
		<div class="faq" data-faq>
			<details data-r open><summary>How fast will my order arrive?</summary><div class="ans">Orders ship within 24 hours. Express delivery usually arrives in about two days, standard delivery in three to five.</div></details>
			<details data-r style="--d:.05s"><summary>What if I don't love it?</summary><div class="ans">You have 30 days to return it for a full refund. No forms, no awkward questions. Just message us.</div></details>
			<details data-r style="--d:.1s"><summary>Is checkout safe?</summary><div class="ans">Yes. Payments are processed through secure, encrypted gateways, and we never store your card details.</div></details>
			<details data-r style="--d:.15s"><summary>Can I order as a gift?</summary><div class="ans">Absolutely. The Signature and Collector packs include premium gift packaging, and you can add a personal note at checkout.</div></details>
			<details data-r style="--d:.2s"><summary>How do I get help?</summary><div class="ans">Email us at <a href="mailto:<?php echo esc_attr( antispambot( $mail ) ); ?>" style="color:var(--a)"><?php echo esc_html( antispambot( $mail ) ); ?></a> and a real person will reply quickly, any day of the week.</div></details>
		</div>
	</div>
</section>

<!-- ============ FINAL CTA ============ -->
<section class="final" id="order">
	<div class="wrap">
		<div class="final__box" data-r="scale">
			<h2><?php echo sr_highlight( sr_opt( 'final_title', 'Ready to make it *yours?*' ) ); // phpcs:ignore ?></h2>
			<p><?php echo esc_html( sr_opt( 'final_sub', 'Join thousands of happy customers. Order today and get free delivery plus a 30-day money-back promise.' ) ); ?></p>
			<div class="row">
				<a class="btn btn--primary btn--lg" data-magnetic href="<?php echo $cta_url; // phpcs:ignore ?>"><?php echo $cta_txt; // phpcs:ignore ?> <?php echo sr_icon( 'arrow' ); // phpcs:ignore ?></a>
				<a class="btn btn--ghost btn--lg" href="mailto:<?php echo esc_attr( antispambot( $mail ) ); ?>">Talk to us</a>
			</div>
			<p class="fine">★★★★★ Rated 4.9/5 by 12,000+ customers</p>
		</div>
	</div>
</section>

<?php get_footer(); ?>
