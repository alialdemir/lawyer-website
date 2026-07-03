<?php
/**
 * Default Page Template
 *
 * @package Justice_Distinction
 */

get_header(); ?>

<main>
    <section class="py-section-padding px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-8"><?php the_title(); ?></h1>
                <div class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed max-w-4xl">
                    <?php the_content(); ?>
                </div>
            </article>
            <?php
        endwhile;
        ?>
    </section>
</main>

<?php get_footer(); ?>
