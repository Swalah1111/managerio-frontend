<?php
/**
 * G82K Storefront Child Theme Functions
 * Clean solution for G82K Automotive Locksmith Supply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue scripts and styles
 */
add_action( 'wp_enqueue_scripts', function() {
    // Child theme styles
    wp_enqueue_style(
        'g82k-styles',
        get_stylesheet_directory_uri() . '/assets/css/g82k.css',
        array( 'storefront-style' ),
        '1.0.1'
    );

    // Google Fonts - Inter
    wp_enqueue_style( 'g82k-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap', array(), null );

    // Custom JS
    wp_enqueue_script(
        'g82k-js',
        get_stylesheet_directory_uri() . '/assets/js/g82k.js',
        array( 'jquery' ),
        '1.0.1',
        true
    );
}, 20 );

/**
 * Theme Setup
 */
add_action( 'after_setup_theme', function() {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    // Custom Logo
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
} );

/**
 * Rebuild Header
 * Removing default Storefront elements and rebuilding a compact one
 */
add_action( 'init', function() {
    // Remove default storefront header elements
    remove_action( 'storefront_header', 'storefront_product_search', 40 );
    remove_action( 'storefront_header', 'storefront_header_cart', 60 );
    remove_action( 'storefront_header', 'storefront_primary_navigation', 50 );
    remove_action( 'storefront_header', 'storefront_secondary_navigation', 30 );
}, 10 );

// Add Utility Bar
add_action( 'storefront_before_header', function() {
    ?>
    <div class="g82k-utility-bar">
        <div class="col-full">
            <span>Trade automotive keys, remotes and diagnostics</span>
            <div class="utility-links">
                <a href="/contact/">Help & Compatibility</a>
                <a href="/my-account/">My Account</a>
            </div>
        </div>
    </div>
    <?php
}, 5 );

// Add Cart & Search back to header in compact format
add_action( 'storefront_header', function() {
    ?>
    <div class="g82k-header-right">
        <?php storefront_product_search(); ?>
        <?php storefront_header_cart(); ?>
    </div>
    <?php
}, 40 );

// Add Primary Navigation below header or inside if enough space
// We'll keep it in its own container for better mobile handling
add_action( 'storefront_header', 'storefront_primary_navigation', 50 );

/**
 * WooCommerce Customizations
 */

// Change "Add to Cart" text
add_filter( 'woocommerce_product_add_to_cart_text', function() {
    return __( 'View Details', 'g82k' ); // Since products are drafts/trade
} );

// Change breadcrumb delimiter
add_filter( 'woocommerce_breadcrumb_defaults', function( $defaults ) {
    $defaults['delimiter'] = ' <span class="sep">/</span> ';
    return $defaults;
} );

/**
 * Homepage Template Logic
 * If we use a PHP template, we can define the structure here or in front-page.php
 */

// We will use front-page.php for the premium homepage layout.
