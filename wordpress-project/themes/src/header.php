<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        <?php echo jd_tailwind_config(); ?>
    </script>
    <?php wp_head(); ?>
</head>
<body  <?php body_class( 'bg-surface text-on-surface font-body-md selection:bg-secondary-container selection:text-on-secondary-container' ); ?>>
<?php wp_body_open(); ?>

<!-- TopNavBar -->
<header class="docked full-width top-0 sticky z-50 bg-surface/80 glass-nav">
    <nav class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto py-stack-md">
        <div class="font-headline-md font-bold text-primary whitespace-nowrap text-[clamp(16px,2.5vw,32px)]">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php bloginfo( 'name' ); ?>
            </a>
        </div>

        <div class="hidden md:flex items-center gap-2 xl:gap-stack-lg">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'flex items-center gap-stack-lg',
                    'fallback_cb'    => false,
                    'walker'         => new JD_Primary_Walker(),
                ) );
            } else {
                jd_fallback_primary_menu();
            }
            ?>
        </div>

        <div class="flex items-center gap-stack-md">
            <div class="hidden lg:flex items-center gap-2">
                <?php
                $jd_current_lang = function_exists( 'jd_get_active_lang' ) && jd_get_active_lang() === 'en' ? 'en' : 'tr';
                $jd_toggle_lang = $jd_current_lang === 'tr' ? 'en' : 'tr';
                $jd_label = $jd_toggle_lang === 'tr' ? 'TR' : 'EN';
                $jd_current_url = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                $jd_separator = strpos( $jd_current_url, '?' ) === false ? '?' : '&';
                ?>
                <a href="<?php echo esc_url( $jd_current_url . $jd_separator . 'jd_lang=' . $jd_toggle_lang ); ?>" class="text-on-surface-variant font-label-caps text-label-caps hover:text-secondary transition-all"><?php echo esc_html( $jd_label ); ?></a>
            </div>
            <?php /*
            <a href="<?php echo esc_url( home_url( '/appointment' ) ); ?>" class="bg-primary text-on-primary px-6 py-2.5 rounded-lg font-label-caps text-label-caps hover:bg-secondary transition-all duration-300 transform active:scale-95">
                <?php esc_html_e( 'Randevu Al', 'justice-distinction' ); ?>
            </a>
            */ ?>
        </div>
    </nav>
</header>

<?php get_template_part( 'template-parts/floating-actions' ); ?>
