<?php
/**
 * 404 Template
 *
 * @package Justice_Distinction
 */

get_header(); ?>

<main>
    <section class="min-h-[70vh] flex items-center justify-center py-section-padding px-margin-mobile md:px-margin-desktop">
        <div class="text-center max-w-lg">
            <span class="material-symbols-outlined text-outline-variant text-8xl block mb-8">error_outline</span>
            <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-6">404</h1>
            <p class="font-display-lg-mobile text-[28px] text-primary mb-4"><?php esc_html_e( 'Sayfa Bulunamadı', 'justice-distinction' ); ?></p>
            <p class="font-body-lg text-on-surface-variant mb-12">
                <?php esc_html_e( 'Aradığınız sayfa taşınmış, kaldırılmış veya hiç var olmamış olabilir.', 'justice-distinction' ); ?>
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="px-8 py-4 bg-primary text-white font-label-caps rounded-lg hover:bg-secondary transition-all">
                    <?php esc_html_e( 'ANASAYFAYA DÖN', 'justice-distinction' ); ?>
                </a>
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="px-8 py-4 border border-primary text-primary font-label-caps rounded-lg hover:bg-primary hover:text-white transition-all">
                    <?php esc_html_e( 'İLETİŞİME GEÇ', 'justice-distinction' ); ?>
                </a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
