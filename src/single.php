<?php
/**
 * Single Post Template
 *
 * @package Justice_Distinction
 */

get_header(); ?>

<main>
    <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="w-full h-[50vh] min-h-[400px] overflow-hidden relative">
                    <?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-full object-cover' ) ); ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-primary-container/60 to-transparent"></div>
                </div>
            <?php endif; ?>

            <section class="py-section-padding px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
                <div class="max-w-4xl mx-auto">
                    <?php
                    $jd_categories = get_the_category();
                    if ( ! empty( $jd_categories ) ) :
                        ?>
                        <span class="font-label-caps text-secondary bg-secondary-container px-4 py-2 rounded-full text-[10px] mb-6 inline-block">
                            <?php echo esc_html( $jd_categories[0]->name ); ?>
                        </span>
                    <?php endif; ?>

                    <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-6"><?php the_title(); ?></h1>

                    <div class="flex items-center gap-4 mb-12 text-on-surface-variant font-body-md">
                        <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                            <?php echo get_the_date(); ?>
                        </time>
                        <span>·</span>
                        <span><?php echo esc_html( get_the_author() ); ?></span>
                    </div>

                    <div class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed space-y-6">
                        <?php the_content(); ?>
                    </div>

                    <?php
                    wp_link_pages( array(
                        'before' => '<div class="page-links mt-8 font-label-caps">' . esc_html__( 'Sayfalar:', 'justice-distinction' ),
                        'after'  => '</div>',
                    ) );
                    ?>

                    <div class="mt-16 pt-8 border-t border-outline-variant">
                        <?php
                        if ( comments_open() || get_comments_number() ) {
                            comments_template();
                        }
                        ?>
                    </div>
                </div>
            </section>
        </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
