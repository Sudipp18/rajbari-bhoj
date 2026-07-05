<?php
/**
 * Rajbari Bhoj functions and definitions
 *
 * @package Rajbari_Bhoj
 */

if ( ! function_exists( 'rajbari_bhoj_setup' ) ) :
	function rajbari_bhoj_setup() {
		// Add theme support
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		) );

		// Register navigation menus
		register_nav_menus( array(
			'primary' => esc_html__( 'Primary Menu', 'rajbari-bhoj' ),
		) );
	}
endif;
add_action( 'after_setup_theme', 'rajbari_bhoj_setup' );

function rajbari_bhoj_scripts() {
	// Enqueue Google Fonts
	wp_enqueue_style( 'rajbari-bhoj-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Lato:wght@300;400;700&family=Oswald:wght@500;600;700&display=swap', array(), null );

	// Enqueue DearFlip CSS & JS
	wp_enqueue_style( 'dearflip-cdn-css', 'https://cdn.jsdelivr.net/npm/dearflip@2.2.19/dist/css/dearflip.min.css', array(), '2.2.19' );
	wp_enqueue_script( 'dearflip-cdn-js', 'https://cdn.jsdelivr.net/npm/dearflip@2.2.19/dist/js/dearflip.min.js', array(), '2.2.19', true );

	// Enqueue Main Stylesheet
	wp_enqueue_style( 'rajbari-bhoj-style', get_template_directory_uri() . '/assets/css/style.css', array(), '1.0' );

	// Enqueue Main JS
	wp_enqueue_script( 'rajbari-bhoj-main-js', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'rajbari_bhoj_scripts' );


/**
 * Append custom body class for the Home page
 */
function rajbari_add_body_classes($classes) {
  if (is_front_page()) {
    $classes[] = 'page-home';
  }
  return $classes;
}
add_filter('body_class', 'rajbari_add_body_classes');


/**
 * Append body classes for custom page templates
 */
function rajbari_add_template_body_classes($classes) {
  if (is_page_template('page-about.php')) { $classes[] = 'page-about'; }
  if (is_page_template('page-menu.php')) { $classes[] = 'page-menu'; }
  if (is_page_template('page-services.php')) { $classes[] = 'page-services'; }
  if (is_page_template('page-gallery.php')) { $classes[] = 'page-gallery'; }
  if (is_page_template('page-contact.php')) { $classes[] = 'page-contact'; }
  return $classes;
}
add_filter('body_class', 'rajbari_add_template_body_classes');


/**
 * Append body class for location landing page template
 */
function rajbari_add_location_body_classes($classes) {
  if (is_page_template('page-location.php')) {
    $classes[] = 'page-location';
  }
  return $classes;
}
add_filter('body_class', 'rajbari_add_location_body_classes');

/**
 * Output dynamic meta description for location pages in head
 */
function rajbari_location_meta_desc() {
  if (is_page_template('page-location.php')) {
    $meta_desc = get_post_meta(get_the_ID(), 'location_meta_description', true);
    if (!empty($meta_desc)) {
      echo '<meta name="description" content="' . esc_attr($meta_desc) . '">' . "\n";
    }
  }
}
add_action('wp_head', 'rajbari_location_meta_desc', 1);
