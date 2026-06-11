<?php
/**
 * The template for displaying the premium homepage.
 */

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">

        <section class="g82k-premium-hero">
            <div class="g82k-hero-inner">
                <span class="g82k-kicker">Premium Automotive Locksmith Supply</span>
                <h1>Precision Engineering for Professional Locksmiths</h1>
                <p class="g82k-hero-copy">G82K provides high-performance smart keys, transponders, and diagnostic equipment. Built for speed, reliability, and precision.</p>

                <div class="g82k-hero-actions">
                    <a href="/shop/" class="button">Browse Catalogue</a>
                    <a href="/contact/" class="button is-style-outline">Check Compatibility</a>
                </div>

                <div class="g82k-proof-row">
                    <div class="wp-block-column">
                        <strong>145+</strong>
                        <span>Catalogue Records staged</span>
                    </div>
                    <div class="wp-block-column">
                        <strong>B2B / B2C</strong>
                        <span>Trade & Retail Ready</span>
                    </div>
                    <div class="wp-block-column">
                        <strong>Quality</strong>
                        <span>Hand-checked Components</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="g82k-section">
            <h2>Shop by Specialist Category</h2>
            <div class="g82k-category-grid">
                <div class="wp-block-column">
                    <h3>Keys & Remotes</h3>
                    <p>Smart keys, remote keys, transponder keys, universal remotes and replacement shells.</p>
                    <a href="/product-category/keys-remotes/" class="button-link">Browse keys →</a>
                </div>
                <div class="wp-block-column">
                    <h3>Programming Tools</h3>
                    <p>Key programmers, OBD tools, EEPROM tools, diagnostic equipment and immobiliser solutions.</p>
                    <a href="/product-category/key-programming-tools/" class="button-link">View tools →</a>
                </div>
                <div class="wp-block-column">
                    <h3>Workshop Accessories</h3>
                    <p>Key fob batteries, RFID products, Faraday pouches, blades and auto locksmith consumables.</p>
                    <a href="/product-category/workshop-accessories/" class="button-link">Shop accessories →</a>
                </div>
            </div>
        </section>

        <section class="g82k-section g82k-fitment-band">
            <div class="col-full">
                <h2>Find the right part before you order</h2>
                <p>Send the make, model, year, frequency, FCC ID, chip type, blade profile and original remote details. G82K keeps imported records in draft until compatibility, price, stock and imagery are checked.</p>
                <a href="/contact/" class="button">Ask for help</a>
            </div>
        </section>

        <section class="g82k-section">
            <h2>Recently Added Diagnostics</h2>
            <?php echo do_shortcode('[products limit="4" columns="4" visibility="featured"]'); ?>
        </section>

        <?php if ( is_active_sidebar( 'homepage-1' ) ) : ?>
            <div class="homepage-widgets">
                <?php dynamic_sidebar( 'homepage-1' ); ?>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php
get_footer();
