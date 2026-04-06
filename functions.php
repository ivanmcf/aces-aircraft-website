<?php
function aces_get_config( $key = null ) {
    $config = array(
        'phone'          => '(775) 783-4883',
        'phone_raw'      => '7757834883',
        'email'          => 'info@acesaircraft.net',
        'address_line1'  => '2323 P-51 Ct, STE 200',
        'address_line2'  => 'Minden, NV 89423',
        'airport'        => 'Minden-Tahoe Airport (MEV)',
        'hours_label'    => 'Monday – Friday, 8:00 AM – 4:00 PM',
        'hours_note'     => 'Closed weekends · After-hours by arrangement',
        'copyright_year' => '2026',
        'footer_tagline' => 'Turbine aircraft maintenance specialists at Minden-Tahoe Airport — turboprops, light jets, and more.',
    );
    return $key ? ( isset( $config[ $key ] ) ? $config[ $key ] : '' ) : $config;
}
function aces_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption' ) );
}
add_action( 'after_setup_theme', 'aces_theme_setup' );
function aces_enqueue_assets() {
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Barlow+Condensed:wght@400;600;700;800&display=swap', array(), null );
    wp_enqueue_style( 'aces-style', get_stylesheet_uri(), array( 'google-fonts' ), '2.1.0' );
}
add_action( 'wp_enqueue_scripts', 'aces_enqueue_assets' );
