<?php
/**
 * Theme Customizer Settings
 *
 * @package Justice_Distinction
 */

function jd_customize_register( $wp_customize ) {
    // Hero Section
    $wp_customize->add_section( 'jd_hero_section', array(
        'title'    => esc_html__( 'Hero Section', 'justice-distinction' ),
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'jd_hero_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'jd_hero_image', array(
        'label'    => esc_html__( 'Hero Background Image', 'justice-distinction' ),
        'section'  => 'jd_hero_section',
        'settings' => 'jd_hero_image',
    ) ) );

    $wp_customize->add_setting( 'jd_hero_tagline', array(
        'default'           => esc_html__( 'HUKUKİ MÜKEMMELİYET', 'justice-distinction' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'jd_hero_tagline', array(
        'label'    => esc_html__( 'Hero Tagline', 'justice-distinction' ),
        'section'  => 'jd_hero_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'jd_hero_title', array(
        'default'           => esc_html__( 'Geleceğinizi Güvenle İnşa Edin.', 'justice-distinction' ),
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'jd_hero_title', array(
        'label'    => esc_html__( 'Hero Title', 'justice-distinction' ),
        'section'  => 'jd_hero_section',
        'type'     => 'textarea',
    ) );

    $wp_customize->add_setting( 'jd_hero_description', array(
        'default'           => esc_html__( 'Karmaşık hukuki süreçlerde, tecrübe ve titizlikle yanınızdayız.', 'justice-distinction' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'jd_hero_description', array(
        'label'    => esc_html__( 'Hero Description', 'justice-distinction' ),
        'section'  => 'jd_hero_section',
        'type'     => 'textarea',
    ) );

    // About Section
    $wp_customize->add_section( 'jd_about_section', array(
        'title'    => esc_html__( 'About Section', 'justice-distinction' ),
        'priority' => 35,
    ) );

    $wp_customize->add_setting( 'jd_about_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'jd_about_image', array(
        'label'    => esc_html__( 'About Section Image', 'justice-distinction' ),
        'section'  => 'jd_about_section',
    ) ) );

    $wp_customize->add_setting( 'jd_about_portrait', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'jd_about_portrait', array(
        'label'    => esc_html__( 'About Page Portrait', 'justice-distinction' ),
        'section'  => 'jd_about_section',
    ) ) );

    // Footer
    $wp_customize->add_section( 'jd_footer_section', array(
        'title'    => esc_html__( 'Footer Settings', 'justice-distinction' ),
        'priority' => 40,
    ) );

    $wp_customize->add_setting( 'jd_footer_description', array(
        'default'           => esc_html__( 'Hukukun her alanında dinamik ve güvenilir çözümler üreten butik bir hukuk bürosu.', 'justice-distinction' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'jd_footer_description', array(
        'label'    => esc_html__( 'Footer Description', 'justice-distinction' ),
        'section'  => 'jd_footer_section',
        'type'     => 'textarea',
    ) );

    // Gallery Images
    $wp_customize->add_section( 'jd_gallery_section', array(
        'title'    => esc_html__( 'Gallery Images', 'justice-distinction' ),
        'priority' => 45,
    ) );

    for ( $i = 1; $i <= 4; $i++ ) {
        $wp_customize->add_setting( 'jd_gallery_' . $i, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'jd_gallery_' . $i, array(
            'label'    => sprintf( esc_html__( 'Gallery Image %d', 'justice-distinction' ), $i ),
            'section'  => 'jd_gallery_section',
        ) ) );
    }
}
add_action( 'customize_register', 'jd_customize_register' );
