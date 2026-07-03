<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="w-full h-full bg-cover bg-center brightness-[0.7]" style="background-image: url('<?php echo esc_url( get_theme_mod( 'jd_hero_image', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBHajnIM_I7ptNm6gyXmC5GJ2Xn6lX-Dq1UFL1jtxr1-YESE9iawfDEuAoXGulDg9TTJdU9qC9Pa3IL17pDsLPNfTM9ALcctr_pdmP689vQQDJvWEZIDFYMif0wOxBiamix_lVu6ANwphcapE46bEt-AnHCzhJr8OSdjzKCcHdYtbLT-hc0wfjuwtsHzQBOHsZ444NUGaxZeQEnkO0o5pS8OwEnDK4A244b-rlFz106CnDnQfe0a9M8' ) ); ?>');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-primary-container/80 to-transparent"></div>
    </div>
    <div class="relative z-10 w-full px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto py-section-padding">
        <div class="max-w-2xl text-white">
            <span class="font-label-caps text-secondary-fixed tracking-[0.2em] mb-stack-md block"><?php echo esc_html( __( get_theme_mod( 'jd_hero_tagline', 'HUKUKİ MÜKEMMELİYET' ), 'justice-distinction' ) ); ?></span>
            <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg mb-stack-lg leading-tight"><?php echo wp_kses_post( __( get_theme_mod( 'jd_hero_title', 'Geleceğinizi Güvenle İnşa Edin.' ), 'justice-distinction' ) ); ?></h1>
            <p class="font-body-lg text-body-lg text-on-primary-container mb-12 max-w-lg">
                <?php echo esc_html( __( get_theme_mod( 'jd_hero_description', 'Karmaşık hukuki süreçlerde, tecrübe ve titizlikle yanınızdayız. Modern dünyanın gerektirdiği çeviklikle, geleneksel güveni birleştiriyoruz.' ), 'justice-distinction' ) ); ?>
            </p>
            <div class="flex flex-wrap gap-stack-md">
                <a class="px-8 py-4 bg-secondary text-white font-label-caps rounded-lg hover:bg-secondary/90 transition-all duration-300 shadow-xl shadow-secondary/20" href="#contact"><?php esc_html_e( 'ÜCRETSİZ DANIŞMANLIK', 'justice-distinction' ); ?></a>
                <a class="px-8 py-4 border border-white/30 backdrop-blur-sm text-white font-label-caps rounded-lg hover:bg-white/10 transition-all duration-300" href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'KURUMSAL PROFİL', 'justice-distinction' ); ?></a>
            </div>
        </div>
    </div>
</section>
