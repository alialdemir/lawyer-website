<?php
/**
 * Justice & Distinction Theme Functions
 *
 * @package Justice_Distinction
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'JD_THEME_VERSION', '1.0.0' );

/**
 * Theme Setup
 */
function jd_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );

    load_theme_textdomain( 'justice-distinction', get_template_directory() . '/languages' );

    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'justice-distinction' ),
        'footer'  => esc_html__( 'Footer Menu', 'justice-distinction' ),
    ) );
}
add_action( 'after_setup_theme', 'jd_setup' );

/**
 * Enqueue Scripts & Styles
 */
function jd_scripts() {
    // Google Fonts
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap', array(), null );
    
    // Material Symbols
    wp_enqueue_style( 'material-symbols', 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap', array(), null );

    // Custom CSS
    wp_enqueue_style( 'jd-custom', get_template_directory_uri() . '/assets/css/custom.css', array(), JD_THEME_VERSION );

    // Main Theme JS
    wp_enqueue_script( 'jd-scripts', get_template_directory_uri() . '/assets/js/scripts.js', array(), JD_THEME_VERSION, true );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'jd_scripts' );

/**
 * Tailwind Configuration
 */
function jd_tailwind_config() {
    return '
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "surface-tint": "#565e74",
                    "surface": "#fcf8fa",
                    "on-primary-fixed-variant": "#3f465c",
                    "surface-container-highest": "#e4e2e4",
                    "surface-bright": "#fcf8fa",
                    "background": "#fcf8fa",
                    "on-secondary": "#ffffff",
                    "error-container": "#ffdad6",
                    "tertiary": "#000000",
                    "primary": "#000000",
                    "surface-variant": "#e4e2e4",
                    "outline": "#76777d",
                    "primary-fixed": "#dae2fd",
                    "primary-container": "#131b2e",
                    "on-tertiary-fixed-variant": "#38485d",
                    "on-tertiary-fixed": "#0b1c30",
                    "on-primary-container": "#7c839b",
                    "on-surface": "#1b1b1d",
                    "on-surface-variant": "#45464d",
                    "surface-container": "#f0edef",
                    "surface-container-high": "#eae7e9",
                    "on-secondary-fixed": "#261a00",
                    "primary-fixed-dim": "#bec6e0",
                    "on-background": "#1b1b1d",
                    "inverse-surface": "#303032",
                    "on-error-container": "#93000a",
                    "error": "#ba1a1a",
                    "outline-variant": "#c6c6cd",
                    "surface-dim": "#dcd9db",
                    "on-secondary-container": "#785f28",
                    "tertiary-container": "#0b1c30",
                    "on-tertiary": "#ffffff",
                    "on-tertiary-container": "#75859d",
                    "on-primary": "#ffffff",
                    "tertiary-fixed-dim": "#b7c8e1",
                    "on-error": "#ffffff",
                    "on-primary-fixed": "#131b2e",
                    "surface-container-low": "#f6f3f5",
                    "inverse-on-surface": "#f3f0f2",
                    "surface-container-lowest": "#ffffff",
                    "on-secondary-fixed-variant": "#5a430e",
                    "secondary-fixed": "#ffdf9f",
                    "secondary": "#735b24",
                    "tertiary-fixed": "#d3e4fe",
                    "inverse-primary": "#bec6e0",
                    "secondary-container": "#fedb98"
                },
                borderRadius: {
                    DEFAULT: "0.25rem",
                    lg: "0.5rem",
                    xl: "0.75rem",
                    full: "9999px"
                },
                spacing: {
                    "section-padding": "120px",
                    "stack-md": "16px",
                    "margin-desktop": "64px",
                    "stack-sm": "8px",
                    "gutter": "24px",
                    "container-max": "1280px",
                    "margin-mobile": "20px",
                    "stack-lg": "32px"
                },
                fontFamily: {
                    "headline-sm": ["Playfair Display"],
                    "display-lg-mobile": ["Playfair Display"],
                    "display-lg": ["Playfair Display"],
                    "body-lg": ["Inter"],
                    "label-caps": ["Inter"],
                    "headline-md": ["Playfair Display"],
                    "body-md": ["Inter"]
                },
                fontSize: {
                    "headline-sm": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                    "display-lg-mobile": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                    "display-lg": ["64px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "600"}],
                    "headline-md": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}]
                }
            }
        }
    }';
}

/**
 * Register Widget Areas
 */
function jd_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'justice-distinction' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here.', 'justice-distinction' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title font-headline-sm text-headline-sm text-primary mb-4">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 1', 'justice-distinction' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Footer first column widgets.', 'justice-distinction' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="font-label-caps text-secondary mb-stack-lg">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 2', 'justice-distinction' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Footer second column widgets.', 'justice-distinction' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="font-label-caps text-secondary mb-stack-lg">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 3', 'justice-distinction' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Footer third column widgets.', 'justice-distinction' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="font-label-caps text-secondary mb-stack-lg">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 4', 'justice-distinction' ),
        'id'            => 'footer-4',
        'description'   => esc_html__( 'Footer fourth column widgets.', 'justice-distinction' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="font-label-caps text-secondary mb-stack-lg">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'jd_widgets_init' );

/**
 * Cookie-based Language Switcher
 */
function jd_set_lang_from_cookie() {
    if ( isset( $_GET['jd_lang'] ) && in_array( $_GET['jd_lang'], array( 'tr', 'en' ), true ) ) {
        setcookie( 'jd_lang', $_GET['jd_lang'], time() + YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN );
        $_COOKIE['jd_lang'] = $_GET['jd_lang'];
    }
}
add_action( 'init', 'jd_set_lang_from_cookie' );

function jd_get_active_lang() {
    $lang = isset( $_GET['jd_lang'] ) ? $_GET['jd_lang'] : ( isset( $_COOKIE['jd_lang'] ) ? $_COOKIE['jd_lang'] : '' );
    return $lang;
}

function jd_locale_filter( $locale ) {
    if ( jd_get_active_lang() === 'en' ) {
        return 'en_US';
    }
    $wplang = get_option( 'WPLANG' );
    if ( ! empty( $wplang ) ) {
        return $wplang;
    }
    return $locale;
}
add_filter( 'locale', 'jd_locale_filter', 9999 );

/**
 * Practice Area Rewrite Rules
 */
function jd_practice_rewrite() {
    add_rewrite_rule( '^practice/([^/]+)/?$', 'index.php?practice_area=$matches[1]', 'top' );
}
add_action( 'init', 'jd_practice_rewrite' );

function jd_practice_query_vars( $vars ) {
    $vars[] = 'practice_area';
    return $vars;
}
add_filter( 'query_vars', 'jd_practice_query_vars' );

function jd_practice_template( $template ) {
    if ( get_query_var( 'practice_area' ) ) {
        $new_template = get_template_directory() . '/page-practice-area.php';
        if ( file_exists( $new_template ) ) {
            return $new_template;
        }
    }
    return $template;
}
add_filter( 'template_include', 'jd_practice_template', 99 );

/**
 * Customizer Settings
 */
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/polylang-strings.php';
