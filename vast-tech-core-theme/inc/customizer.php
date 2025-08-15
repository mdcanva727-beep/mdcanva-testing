<?php
/**
 * Vast Tech Core Theme Customizer
 *
 * @package Vast_Tech_Core_Theme
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function vast_tech_core_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'vast_tech_core_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'vast_tech_core_customize_partial_blogdescription',
			)
		);
	}

    // Theme Options Panel
    $wp_customize->add_panel( 'vast_tech_core_theme_options', array(
        'title'       => __( 'Theme Options', 'vast-tech-core-theme' ),
        'priority'    => 10,
        'capability'  => 'edit_theme_options',
    ) );

    // Colors Section
    $wp_customize->add_section( 'vast_tech_core_colors_section', array(
        'title'       => __( 'Colors', 'vast-tech-core-theme' ),
        'priority'    => 10,
        'capability'  => 'edit_theme_options',
        'panel'       => 'vast_tech_core_theme_options',
    ) );

    // Background Color Setting
    $wp_customize->add_setting( 'vast_tech_core_background_color', array(
        'default'     => '#071A2D',
        'transport'   => 'refresh',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'vast_tech_core_background_color', array(
        'label'       => __( 'Background Color', 'vast-tech-core-theme' ),
        'section'     => 'vast_tech_core_colors_section',
    ) ) );

    // Text Color Setting
    $wp_customize->add_setting( 'vast_tech_core_text_color', array(
        'default'     => '#FFFFFF',
        'transport'   => 'refresh',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'vast_tech_core_text_color', array(
        'label'       => __( 'Text Color', 'vast-tech-core-theme' ),
        'section'     => 'vast_tech_core_colors_section',
    ) ) );

    // Accent Color Setting
    $wp_customize->add_setting( 'vast_tech_core_accent_color', array(
        'default'     => '#00C4FF',
        'transport'   => 'refresh',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'vast_tech_core_accent_color', array(
        'label'       => __( 'Accent Color', 'vast-tech-core-theme' ),
        'section'     => 'vast_tech_core_colors_section',
    ) ) );

    // Homepage Sections Section
    $wp_customize->add_section( 'vast_tech_core_homepage_sections_section', array(
        'title'       => __( 'Homepage Sections', 'vast-tech-core-theme' ),
        'priority'    => 20,
        'capability'  => 'edit_theme_options',
        'panel'       => 'vast_tech_core_theme_options',
    ) );

    // Hero Section Settings
    $wp_customize->add_setting( 'vast_tech_core_hero_show', array(
        'default'     => true,
        'transport'   => 'refresh',
        'sanitize_callback' => 'vast_tech_core_sanitize_checkbox',
    ) );

    $wp_customize->add_control( 'vast_tech_core_hero_show', array(
        'label'       => __( 'Show Hero Section', 'vast-tech-core-theme' ),
        'section'     => 'vast_tech_core_homepage_sections_section',
        'type'        => 'checkbox',
    ) );

    $wp_customize->add_setting( 'vast_tech_core_hero_title', array(
        'default'     => __( 'Welcome to Vast Tech Core', 'vast-tech-core-theme' ),
        'transport'   => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'vast_tech_core_hero_title', array(
        'label'       => __( 'Hero Title', 'vast-tech-core-theme' ),
        'section'     => 'vast_tech_core_homepage_sections_section',
        'type'        => 'text',
    ) );

    $wp_customize->add_setting( 'vast_tech_core_hero_subtitle', array(
        'default'     => __( 'Your partner in digital growth.', 'vast-tech-core-theme' ),
        'transport'   => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'vast_tech_core_hero_subtitle', array(
        'label'       => __( 'Hero Subtitle', 'vast-tech-core-theme' ),
        'section'     => 'vast_tech_core_homepage_sections_section',
        'type'        => 'text',
    ) );

    // Services Section Settings
    $wp_customize->add_setting( 'vast_tech_core_services_show', array( 'default' => true, 'transport' => 'refresh', 'sanitize_callback' => 'vast_tech_core_sanitize_checkbox' ) );
    $wp_customize->add_control( 'vast_tech_core_services_show', array( 'label' => __( 'Show Services Section', 'vast-tech-core-theme' ), 'section' => 'vast_tech_core_homepage_sections_section', 'type' => 'checkbox' ) );
    $wp_customize->add_setting( 'vast_tech_core_services_title', array( 'default' => __( 'Our Services', 'vast-tech-core-theme' ), 'transport' => 'refresh', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'vast_tech_core_services_title', array( 'label' => __( 'Services Title', 'vast-tech-core-theme' ), 'section' => 'vast_tech_core_homepage_sections_section', 'type' => 'text' ) );

    // Portfolio Section Settings
    $wp_customize->add_setting( 'vast_tech_core_portfolio_show', array( 'default' => true, 'transport' => 'refresh', 'sanitize_callback' => 'vast_tech_core_sanitize_checkbox' ) );
    $wp_customize->add_control( 'vast_tech_core_portfolio_show', array( 'label' => __( 'Show Portfolio Section', 'vast-tech-core-theme' ), 'section' => 'vast_tech_core_homepage_sections_section', 'type' => 'checkbox' ) );
    $wp_customize->add_setting( 'vast_tech_core_portfolio_title', array( 'default' => __( 'Our Work', 'vast-tech-core-theme' ), 'transport' => 'refresh', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'vast_tech_core_portfolio_title', array( 'label' => __( 'Portfolio Title', 'vast-tech-core-theme' ), 'section' => 'vast_tech_core_homepage_sections_section', 'type' => 'text' ) );
    $wp_customize->add_setting( 'vast_tech_core_portfolio_subtitle', array( 'default' => __( 'Here are some of our recent projects.', 'vast-tech-core-theme' ), 'transport' => 'refresh', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'vast_tech_core_portfolio_subtitle', array( 'label' => __( 'Portfolio Subtitle', 'vast-tech-core-theme' ), 'section' => 'vast_tech_core_homepage_sections_section', 'type' => 'text' ) );

    // About Section Settings
    $wp_customize->add_setting( 'vast_tech_core_about_show', array( 'default' => true, 'transport' => 'refresh', 'sanitize_callback' => 'vast_tech_core_sanitize_checkbox' ) );
    $wp_customize->add_control( 'vast_tech_core_about_show', array( 'label' => __( 'Show About Section', 'vast-tech-core-theme' ), 'section' => 'vast_tech_core_homepage_sections_section', 'type' => 'checkbox' ) );
    $wp_customize->add_setting( 'vast_tech_core_about_title', array( 'default' => __( 'About Us', 'vast-tech-core-theme' ), 'transport' => 'refresh', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'vast_tech_core_about_title', array( 'label' => __( 'About Title', 'vast-tech-core-theme' ), 'section' => 'vast_tech_core_homepage_sections_section', 'type' => 'text' ) );
    $wp_customize->add_setting( 'vast_tech_core_about_content', array( 'default' => __( 'We are a team of passionate digital experts.', 'vast-tech-core-theme' ), 'transport' => 'refresh', 'sanitize_callback' => 'wp_kses_post' ) );
    $wp_customize->add_control( 'vast_tech_core_about_content', array( 'label' => __( 'About Content', 'vast-tech-core-theme' ), 'section' => 'vast_tech_core_homepage_sections_section', 'type' => 'textarea' ) );

    // Contact Section Settings
    $wp_customize->add_setting( 'vast_tech_core_contact_show', array( 'default' => true, 'transport' => 'refresh', 'sanitize_callback' => 'vast_tech_core_sanitize_checkbox' ) );
    $wp_customize->add_control( 'vast_tech_core_contact_show', array( 'label' => __( 'Show Contact Section', 'vast-tech-core-theme' ), 'section' => 'vast_tech_core_homepage_sections_section', 'type' => 'checkbox' ) );
    $wp_customize->add_setting( 'vast_tech_core_contact_title', array( 'default' => __( 'Contact Us', 'vast-tech-core-theme' ), 'transport' => 'refresh', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'vast_tech_core_contact_title', array( 'label' => __( 'Contact Title', 'vast-tech-core-theme' ), 'section' => 'vast_tech_core_homepage_sections_section', 'type' => 'text' ) );
    $wp_customize->add_setting( 'vast_tech_core_contact_content', array( 'default' => __( 'Get in touch with us today.', 'vast-tech-core-theme' ), 'transport' => 'refresh', 'sanitize_callback' => 'wp_kses_post' ) );
    $wp_customize->add_control( 'vast_tech_core_contact_content', array( 'label' => __( 'Contact Content', 'vast-tech-core-theme' ), 'section' => 'vast_tech_core_homepage_sections_section', 'type' => 'textarea' ) );

}
add_action( 'customize_register', 'vast_tech_core_customize_register' );

/**
 * Sanitize checkbox.
 *
 * @param bool $checked Whether the checkbox is checked.
 * @return bool Whether the checkbox is checked.
 */
function vast_tech_core_sanitize_checkbox( $checked ) {
    return ( ( isset( $checked ) && true === $checked ) ? true : false );
}


/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function vast_tech_core_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function vast_tech_core_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * This will output the custom WordPress settings to the live theme's WP head.
 */
function vast_tech_core_customizer_css() {
    ?>
    <style type="text/css">
        body {
            background-color: <?php echo get_theme_mod( 'vast_tech_core_background_color', '#071A2D' ); ?> !important;
            color: <?php echo get_theme_mod( 'vast_tech_core_text_color', '#FFFFFF' ); ?> !important;
        }
        a,
        .site-description,
        .main-navigation a:hover,
        #hero p,
        .service h3 {
            color: <?php echo get_theme_mod( 'vast_tech_core_accent_color', '#00C4FF' ); ?> !important;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'vast_tech_core_customizer_css' );
