<?php
/**
 * The template for displaying the homepage.
 *
 * @package Vast_Tech_Core_Theme
 */

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">

        <?php if ( get_theme_mod( 'vast_tech_core_hero_show', true ) ) : ?>
            <section id="hero" class="homepage-section">
                <div class="container">
                    <h1><?php echo esc_html( get_theme_mod( 'vast_tech_core_hero_title', __( 'Welcome to Vast Tech Core', 'vast-tech-core-theme' ) ) ); ?></h1>
                    <p><?php echo esc_html( get_theme_mod( 'vast_tech_core_hero_subtitle', __( 'Your partner in digital growth.', 'vast-tech-core-theme' ) ) ); ?></p>
                </div>
            </section>
        <?php endif; ?>

        <?php if ( get_theme_mod( 'vast_tech_core_services_show', true ) ) : ?>
            <section id="services" class="homepage-section">
                <div class="container">
                    <h2><?php echo esc_html( get_theme_mod( 'vast_tech_core_services_title', __( 'Our Services', 'vast-tech-core-theme' ) ) ); ?></h2>
                    <div class="services-grid">
                        <div class="service">
                            <h3>Web Development</h3>
                            <p>We build fast, responsive, and secure websites.</p>
                        </div>
                        <div class="service">
                            <h3>SEO</h3>
                            <p>Get your website to the top of search engine results.</p>
                        </div>
                        <div class="service">
                            <h3>Digital Marketing</h3>
                            <p>We create and manage effective digital marketing campaigns.</p>
                        </div>
                        <div class="service">
                            <h3>Facebook Ads</h3>
                            <p>Reach your target audience with our expert Facebook Ads management.</p>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <?php if ( get_theme_mod( 'vast_tech_core_portfolio_show', true ) ) : ?>
            <section id="portfolio" class="homepage-section">
                <div class="container">
                    <h2><?php echo esc_html( get_theme_mod( 'vast_tech_core_portfolio_title', __( 'Our Work', 'vast-tech-core-theme' ) ) ); ?></h2>
                    <p><?php echo esc_html( get_theme_mod( 'vast_tech_core_portfolio_subtitle', __( 'Here are some of our recent projects.', 'vast-tech-core-theme' ) ) ); ?></p>
                    <?php // Portfolio items will be displayed here later ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ( get_theme_mod( 'vast_tech_core_about_show', true ) ) : ?>
            <section id="about" class="homepage-section">
                <div class="container">
                    <h2><?php echo esc_html( get_theme_mod( 'vast_tech_core_about_title', __( 'About Us', 'vast-tech-core-theme' ) ) ); ?></h2>
                    <p><?php echo wp_kses_post( get_theme_mod( 'vast_tech_core_about_content', __( 'We are a team of passionate digital experts.', 'vast-tech-core-theme' ) ) ); ?></p>
                </div>
            </section>
        <?php endif; ?>

        <?php if ( get_theme_mod( 'vast_tech_core_contact_show', true ) ) : ?>
            <section id="contact" class="homepage-section">
                <div class="container">
                    <h2><?php echo esc_html( get_theme_mod( 'vast_tech_core_contact_title', __( 'Contact Us', 'vast-tech-core-theme' ) ) ); ?></h2>
                    <p><?php echo wp_kses_post( get_theme_mod( 'vast_tech_core_contact_content', __( 'Get in touch with us today.', 'vast-tech-core-theme' ) ) ); ?></p>
                    <?php // Contact form will be added here later ?>
                </div>
            </section>
        <?php endif; ?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php get_footer(); ?>
