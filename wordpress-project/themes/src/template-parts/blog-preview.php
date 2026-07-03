<!-- Featured Insights (Blog Preview) -->
<section class="py-section-padding bg-surface">
    <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <div class="flex justify-between items-end mb-16">
            <div>
                <span class="font-label-caps text-secondary block mb-stack-sm"><?php esc_html_e( 'GÜNCEL HUKUK', 'justice-distinction' ); ?></span>
                <h2 class="font-headline-md text-headline-md text-primary"><?php esc_html_e( 'Hukuki Makaleler & Haberler', 'justice-distinction' ); ?></h2>
            </div>
            <a class="font-label-caps text-secondary border-b border-secondary pb-1 hover:text-primary hover:border-primary transition-all" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'TÜMÜNÜ GÖR', 'justice-distinction' ); ?></a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            <?php
            $jd_recent_posts = new WP_Query( array(
                'posts_per_page'      => 3,
                'ignore_sticky_posts' => true,
            ) );

            if ( $jd_recent_posts->have_posts() ) :
                while ( $jd_recent_posts->have_posts() ) :
                    $jd_recent_posts->the_post();
                    $jd_categories = get_the_category();
                    $jd_category_name = ! empty( $jd_categories ) ? $jd_categories[0]->name : '';
                    ?>
                    <article class="group">
                        <div class="aspect-video mb-6 overflow-hidden rounded-lg">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700' ) ); ?>
                            <?php else : ?>
                                <div class="w-full h-full bg-surface-dim flex items-center justify-center">
                                    <span class="material-symbols-outlined text-outline-variant text-6xl">gavel</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ( $jd_category_name ) : ?>
                            <span class="font-label-caps text-on-secondary-fixed-variant bg-secondary-container px-3 py-1 rounded-full text-[10px] mb-4 inline-block"><?php echo esc_html( $jd_category_name ); ?></span>
                        <?php endif; ?>
                        <h3 class="font-headline-sm text-[20px] mb-3 group-hover:text-secondary transition-colors">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <p class="font-body-md text-on-surface-variant line-clamp-2"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 15, '...' ) ); ?></p>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>
