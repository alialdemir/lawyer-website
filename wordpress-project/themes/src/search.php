<?php
/**
 * Search Results Template
 *
 * @package Justice_Distinction
 */

get_header(); ?>

<main>
    <section class="py-section-padding px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <div class="text-center mb-20">
            <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-4">
                <?php
                printf(
                    /* translators: %s: search query */
                    esc_html__( 'Arama Sonuçları: %s', 'justice-distinction' ),
                    get_search_query()
                );
                ?>
            </h1>
            <div class="w-24 h-1 bg-secondary mx-auto mt-6"></div>
        </div>

        <?php if ( have_posts() ) : ?>
            <div class="max-w-4xl mx-auto space-y-8">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article <?php post_class( 'p-8 bg-surface-container-lowest border border-outline-variant hover:border-secondary transition-all duration-300' ); ?>>
                        <h2 class="font-headline-sm text-headline-sm text-primary mb-3">
                            <a href="<?php the_permalink(); ?>" class="hover:text-secondary transition-colors"><?php the_title(); ?></a>
                        </h2>
                        <p class="font-body-md text-on-surface-variant mb-4"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 25, '...' ) ); ?></p>
                        <span class="font-label-caps text-on-surface-variant/60 text-[11px]"><?php echo get_the_date(); ?></span>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="mt-16">
                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => '<span class="material-symbols-outlined">arrow_back</span>',
                    'next_text' => '<span class="material-symbols-outlined">arrow_forward</span>',
                ) );
                ?>
            </div>
        <?php else : ?>
            <div class="text-center py-20 max-w-lg mx-auto">
                <span class="material-symbols-outlined text-outline-variant text-6xl block mb-6">search_off</span>
                <h2 class="font-headline-md text-headline-md text-primary mb-4"><?php esc_html_e( 'Sonuç bulunamadı', 'justice-distinction' ); ?></h2>
                <p class="font-body-lg text-on-surface-variant mb-8"><?php esc_html_e( 'Aramanızla eşleşen içerik bulunamadı. Lütfen farklı anahtar kelimeler deneyin.', 'justice-distinction' ); ?></p>
                <?php get_search_form(); ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>
