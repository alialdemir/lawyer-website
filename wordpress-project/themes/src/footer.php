    <!-- Footer -->
    <footer class="bg-surface-container-lowest border-t border-outline-variant">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-mobile md:px-margin-desktop py-section-padding max-w-container-max mx-auto">
            <div>
                <div class="font-headline-sm text-headline-sm font-bold text-primary mb-stack-lg">
                    <?php bloginfo( 'name' ); ?>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant mb-stack-lg">
                    <?php echo esc_html( __( get_theme_mod( 'jd_footer_description', 'Hukukun her alanında dinamik ve güvenilir çözümler üreten butik bir hukuk bürosu.' ), 'justice-distinction' ) ); ?>
                </p>
                <div class="flex gap-4">
                    <a class="w-10 h-10 flex items-center justify-center border border-outline-variant rounded-full text-primary hover:bg-secondary hover:text-white hover:border-secondary transition-all" href="#" aria-label="Email">
                        <span class="material-symbols-outlined text-sm">alternate_email</span>
                    </a>
                    <a class="w-10 h-10 flex items-center justify-center border border-outline-variant rounded-full text-primary hover:bg-secondary hover:text-white hover:border-secondary transition-all" href="#" aria-label="Share">
                        <span class="material-symbols-outlined text-sm">share</span>
                    </a>
                </div>
            </div>

            <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                <?php dynamic_sidebar( 'footer-1' ); ?>
            <?php else : ?>
                <div>
                    <h4 class="font-label-caps text-secondary mb-stack-lg"><?php esc_html_e( 'HIZLI BAĞLANTILAR', 'justice-distinction' ); ?></h4>
                    <?php
                    if ( has_nav_menu( 'footer' ) ) {
                        wp_nav_menu( array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'menu_class'     => 'space-y-3 font-body-md text-on-surface-variant',
                            'fallback_cb'    => false,
                        ) );
                    } else {
                        ?>
                        <ul class="space-y-3 font-body-md text-on-surface-variant">
                            <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'Kurumsal', 'justice-distinction' ); ?></a></li>
                            <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/services' ) ); ?>"><?php esc_html_e( 'Çalışma Alanlarımız', 'justice-distinction' ); ?></a></li>
                            <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'İletişim', 'justice-distinction' ); ?></a></li>
                        </ul>
                    <?php } ?>
                </div>
            <?php endif; ?>

            <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                <?php dynamic_sidebar( 'footer-2' ); ?>
            <?php else : ?>
                <div>
                    <h4 class="font-label-caps text-secondary mb-stack-lg"><?php esc_html_e( 'ÇALIŞMA ALANLARI', 'justice-distinction' ); ?></h4>
                    <ul class="space-y-3 font-body-md text-on-surface-variant">
                        <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/practice/divorce' ) ); ?>"><?php esc_html_e( 'Boşanma ve Nafaka', 'justice-distinction' ); ?></a></li>
                        <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/practice/criminal' ) ); ?>"><?php esc_html_e( 'Ceza ve Dolandırıcılık', 'justice-distinction' ); ?></a></li>
                        <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/practice/inheritance' ) ); ?>"><?php esc_html_e( 'Miras ve İzale-i Şuyu', 'justice-distinction' ); ?></a></li>
                        <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/practice/rental' ) ); ?>"><?php esc_html_e( 'Kira ve Sözleşme', 'justice-distinction' ); ?></a></li>
                        <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/practice/labor' ) ); ?>"><?php esc_html_e( 'İşçi Alacak Davaları', 'justice-distinction' ); ?></a></li>
                        <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/practice/debt' ) ); ?>"><?php esc_html_e( 'İcra, Borç ve İflas', 'justice-distinction' ); ?></a></li>
                        <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/practice/compensation' ) ); ?>"><?php esc_html_e( 'Tazminat Davaları', 'justice-distinction' ); ?></a></li>
                        <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/practice/constitutional' ) ); ?>"><?php esc_html_e( 'AYM / AİHM Başvuru', 'justice-distinction' ); ?></a></li>
                        <li><a class="hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/practice/litigation' ) ); ?>"><?php esc_html_e( 'Dava Takibi', 'justice-distinction' ); ?></a></li>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                <?php dynamic_sidebar( 'footer-3' ); ?>
            <?php else : ?>
                <div>
                    <h4 class="font-label-caps text-secondary mb-stack-lg"><?php esc_html_e( 'BÜLTEN', 'justice-distinction' ); ?></h4>
                    <p class="font-body-md text-on-surface-variant mb-4 text-sm"><?php esc_html_e( 'Hukuki güncellemelerden haberdar olun.', 'justice-distinction' ); ?></p>
                    <div class="flex">
                        <input class="bg-surface-container border-0 px-4 py-2 w-full rounded-l-lg focus:ring-1 focus:ring-secondary" placeholder="<?php echo esc_attr__( 'E-posta', 'justice-distinction' ); ?>" type="email">
                        <button class="bg-primary text-white px-4 py-2 rounded-r-lg hover:bg-secondary transition-colors">
                            <span class="material-symbols-outlined">send</span>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="px-margin-mobile md:px-margin-desktop py-6 border-t border-outline-variant max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center text-[13px] text-on-surface-variant">
            <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <a class="hover:text-secondary transition-colors" href="https://www.linkedin.com/in/ali-aldemir/" target="_blank" rel="noopener">Ali Aldemir</a>. <?php esc_html_e( 'Tüm Hakları Saklıdır.', 'justice-distinction' ); ?></p>
            <div class="flex gap-6 mt-4 md:mt-0">
                <a class="hover:text-secondary transition-colors" href="#"><?php esc_html_e( 'KVKK Aydınlatma Metni', 'justice-distinction' ); ?></a>
                <a class="hover:text-secondary transition-colors" href="#"><?php esc_html_e( 'Gizlilik Politikası', 'justice-distinction' ); ?></a>
                <a class="hover:text-secondary transition-colors" href="#"><?php esc_html_e( 'Kullanım Koşulları', 'justice-distinction' ); ?></a>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
