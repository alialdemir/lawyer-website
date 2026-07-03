<?php
/**
 * Fallback Index Template
 *
 * @package Justice_Distinction
 */

get_header(); ?>

<main>
    <section class="py-section-padding px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                ?>
                <article <?php post_class( 'mb-12 pb-12 border-b border-outline-variant last:border-0' ); ?>>
                    <h2 class="font-headline-md text-headline-md text-primary mb-4">
                        <a href="<?php the_permalink(); ?>" class="hover:text-secondary transition-colors"><?php the_title(); ?></a>
                    </h2>
                    <div class="font-body-md text-on-surface-variant mb-4">
                        <?php the_excerpt(); ?>
                    </div>
                    <a href="<?php the_permalink(); ?>" class="font-label-caps text-secondary hover:text-primary transition-colors">
                        <?php esc_html_e( 'Devamını Oku', 'justice-distinction' ); ?> →
                    </a>
                </article>
                <?php
            endwhile;
            the_posts_navigation();
        else :
            ?>
            <div class="text-center py-20">
                <h2 class="font-headline-md text-headline-md text-primary mb-4"><?php esc_html_e( 'İçerik bulunamadı', 'justice-distinction' ); ?></h2>
                <p class="font-body-lg text-on-surface-variant"><?php esc_html_e( 'Henüz hiçbir içerik eklenmemiş.', 'justice-distinction' ); ?></p>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>
