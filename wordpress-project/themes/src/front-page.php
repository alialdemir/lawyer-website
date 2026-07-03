<?php
/**
 * Template Name: Front Page
 *
 * @package Justice_Distinction
 */

get_header(); ?>

<main>
    <?php get_template_part( 'template-parts/hero-home' ); ?>

    <!-- Trust Bar -->
    <section class="bg-surface-container-lowest py-12 border-y border-outline-variant/30">
        <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto flex flex-wrap justify-between items-center opacity-60 grayscale hover:grayscale-0 transition-all duration-700">
            <span class="font-label-caps text-secondary"><?php esc_html_e( 'TÜRKİYE BAROLAR BİRLİĞİ', 'justice-distinction' ); ?></span>
            <span class="font-label-caps text-secondary"><?php esc_html_e( 'KAYSERİ BAROSU', 'justice-distinction' ); ?></span>
            <span class="font-label-caps text-secondary"><?php esc_html_e( 'ULUSLARARASI HUKUKÇULAR BİRLİĞİ', 'justice-distinction' ); ?></span>
            <span class="font-label-caps text-secondary"><?php esc_html_e( 'ARABULUCULUK DAİRESİ', 'justice-distinction' ); ?></span>
            <span class="font-label-caps text-secondary"><?php esc_html_e( 'KVKK UYUMLULUK', 'justice-distinction' ); ?></span>
        </div>
    </section>

    <?php get_template_part( 'template-parts/services-grid' ); ?>
    <?php get_template_part( 'template-parts/stats-section' ); ?>
    <?php get_template_part( 'template-parts/about-philosophy' ); ?>
    <?php get_template_part( 'template-parts/contact-section-home' ); ?>
</main>

<?php get_footer(); ?>
