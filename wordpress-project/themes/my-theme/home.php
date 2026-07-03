<?php
/**
 * Blog Index Template
 *
 * @package Justice_Distinction
 */

get_header(); ?>

<main>
    <section class="py-section-padding px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <div class="text-center mb-20">
            <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-6">
                <?php echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) ?: __( 'Hukuki Makaleler', 'justice-distinction' ) ); ?>
            </h1>
            <div class="w-24 h-1 bg-secondary mx-auto"></div>
        </div>

        <?php if ( have_posts() ) : ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article <?php post_class( 'group' ); ?>>
                        <div class="aspect-video mb-6 overflow-hidden rounded-lg">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700' ) ); ?>
                            <?php else : ?>
                                <div class="w-full h-full bg-surface-dim flex items-center justify-center">
                                    <span class="material-symbols-outlined text-outline-variant text-6xl">gavel</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php
                        $jd_categories = get_the_category();
                        if ( ! empty( $jd_categories ) ) :
                            ?>
                            <span class="font-label-caps text-on-secondary-fixed-variant bg-secondary-container px-3 py-1 rounded-full text-[10px] mb-4 inline-block">
                                <?php echo esc_html( $jd_categories[0]->name ); ?>
                            </span>
                        <?php endif; ?>
                        <h2 class="font-headline-sm text-[20px] mb-3 group-hover:text-secondary transition-colors">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <p class="font-body-md text-on-surface-variant line-clamp-2 mb-4">
                            <?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '...' ) ); ?>
                        </p>
                        <time class="font-label-caps text-on-surface-variant/60 text-[11px]">
                            <?php echo get_the_date(); ?>
                        </time>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="mt-16">
                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => '<span class="material-symbols-outlined">arrow_back</span>',
                    'next_text' => '<span class="material-symbols-outlined">arrow_forward</span>',
                    'class'     => 'flex justify-center gap-2',
                ) );
                ?>
            </div>
        <?php else : ?>
            <div class="text-center py-20">
                <span class="material-symbols-outlined text-outline-variant text-6xl block mb-6">article</span>
                <h2 class="font-headline-md text-headline-md text-primary mb-4"><?php esc_html_e( 'Henüz içerik bulunmuyor', 'justice-distinction' ); ?></h2>
                <p class="font-body-lg text-on-surface-variant"><?php esc_html_e( 'Yazılar yayınlandığında burada görünecektir.', 'justice-distinction' ); ?></p>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>
