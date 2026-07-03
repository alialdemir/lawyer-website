<?php
/**
 * Template Name: Services Page
 *
 * @package Justice_Distinction
 */

get_header(); ?>

<main>
    <!-- Hero Section for Practice Areas -->
    <section class="relative pt-24 pb-16 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-secondary-container/20 rounded-full blur-3xl"></div>
        <div class="relative z-10 max-w-3xl">
            <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-6">
                <?php esc_html_e( 'Çalışma Alanlarımız', 'justice-distinction' ); ?>
            </h1>
            <div class="w-24 h-1 bg-secondary mb-8"></div>
            <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
                <?php esc_html_e( 'Hukukun her alanında uzmanlaşmış kadromuzla, bireysel ve kurumsal müvekkillerimize uluslararası standartlarda profesyonel danışmanlık ve dava takibi hizmeti sunuyoruz.', 'justice-distinction' ); ?>
            </p>
        </div>
    </section>

    <!-- Practice Areas Grid -->
    <section class="py-16 md:py-section-padding px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Ceza Hukuku -->
            <div class="premium-card bg-surface-container-lowest border border-outline-variant p-8 flex flex-col h-full rounded-lg">
                <div class="text-secondary mb-6">
                    <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 0;">gavel</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'Ceza Hukuku', 'justice-distinction' ); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8 flex-grow">
                    <?php esc_html_e( 'Soruşturma ve kovuşturma evrelerinde müşteki, mağdur, şüpheli veya sanık vekilliği ile kapsamlı savunma stratejileri.', 'justice-distinction' ); ?>
                </p>
                <a class="inline-flex items-center gap-2 text-secondary font-label-caps text-label-caps group" href="#">
                    <?php esc_html_e( 'Detaylı Bilgi', 'justice-distinction' ); ?>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <!-- Aile Hukuku -->
            <div class="premium-card bg-surface-container-lowest border border-outline-variant p-8 flex flex-col h-full rounded-lg">
                <div class="text-secondary mb-6">
                    <span class="material-symbols-outlined text-4xl">family_restroom</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'Aile Hukuku', 'justice-distinction' ); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8 flex-grow">
                    <?php esc_html_e( 'Boşanma, velayet, nafaka, mal rejimi tasfiyesi ve soybağı davalarında gizlilik esasına dayalı profesyonel süreç yönetimi.', 'justice-distinction' ); ?>
                </p>
                <a class="inline-flex items-center gap-2 text-secondary font-label-caps text-label-caps group" href="#">
                    <?php esc_html_e( 'Detaylı Bilgi', 'justice-distinction' ); ?>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <!-- Ticaret Hukuku -->
            <div class="premium-card bg-surface-container-lowest border border-outline-variant p-8 flex flex-col h-full rounded-lg">
                <div class="text-secondary mb-6">
                    <span class="material-symbols-outlined text-4xl">corporate_fare</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'Ticaret Hukuku', 'justice-distinction' ); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8 flex-grow">
                    <?php esc_html_e( 'Şirketler hukuku, birleşme ve devralmalar, ticari sözleşmeler ve kurumsal yönetim danışmanlığı hizmetleri.', 'justice-distinction' ); ?>
                </p>
                <a class="inline-flex items-center gap-2 text-secondary font-label-caps text-label-caps group" href="#">
                    <?php esc_html_e( 'Detaylı Bilgi', 'justice-distinction' ); ?>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <!-- İş Hukuku -->
            <div class="premium-card bg-surface-container-lowest border border-outline-variant p-8 flex flex-col h-full rounded-lg">
                <div class="text-secondary mb-6">
                    <span class="material-symbols-outlined text-4xl">work</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'İş Hukuku', 'justice-distinction' ); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8 flex-grow">
                    <?php esc_html_e( 'İşçi ve işveren haklarının korunması, iş sözleşmeleri, kıdem ve ihbar tazminatı ile işe iade davaları takibi.', 'justice-distinction' ); ?>
                </p>
                <a class="inline-flex items-center gap-2 text-secondary font-label-caps text-label-caps group" href="#">
                    <?php esc_html_e( 'Detaylı Bilgi', 'justice-distinction' ); ?>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <!-- Gayrimenkul Hukuku -->
            <div class="premium-card bg-surface-container-lowest border border-outline-variant p-8 flex flex-col h-full rounded-lg">
                <div class="text-secondary mb-6">
                    <span class="material-symbols-outlined text-4xl">domain</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'Gayrimenkul Hukuku', 'justice-distinction' ); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8 flex-grow">
                    <?php esc_html_e( 'Tapu iptal tescil, müdahalenin men\'i, kira sözleşmeleri ve kentsel dönüşüm süreçlerinde hukuki destek.', 'justice-distinction' ); ?>
                </p>
                <a class="inline-flex items-center gap-2 text-secondary font-label-caps text-label-caps group" href="#">
                    <?php esc_html_e( 'Detaylı Bilgi', 'justice-distinction' ); ?>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <!-- İcra ve İflas Hukuku -->
            <div class="premium-card bg-surface-container-lowest border border-outline-variant p-8 flex flex-col h-full rounded-lg">
                <div class="text-secondary mb-6">
                    <span class="material-symbols-outlined text-4xl">account_balance</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'İcra ve İflas Hukuku', 'justice-distinction' ); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8 flex-grow">
                    <?php esc_html_e( 'Alacak tahsili, icra takibi, ihtiyati haciz kararları ve şirketlerin borç yapılandırma süreçleri yönetimi.', 'justice-distinction' ); ?>
                </p>
                <a class="inline-flex items-center gap-2 text-secondary font-label-caps text-label-caps group" href="#">
                    <?php esc_html_e( 'Detaylı Bilgi', 'justice-distinction' ); ?>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <!-- İdare Hukuku -->
            <div class="premium-card bg-surface-container-lowest border border-outline-variant p-8 flex flex-col h-full rounded-lg">
                <div class="text-secondary mb-6">
                    <span class="material-symbols-outlined text-4xl">account_balance_wallet</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'İdare Hukuku', 'justice-distinction' ); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8 flex-grow">
                    <?php esc_html_e( 'İdari işlemlerin iptali, tam yargı davaları, vergi uyuşmazlıkları ve kamu ihale süreçleri danışmanlığı.', 'justice-distinction' ); ?>
                </p>
                <a class="inline-flex items-center gap-2 text-secondary font-label-caps text-label-caps group" href="#">
                    <?php esc_html_e( 'Detaylı Bilgi', 'justice-distinction' ); ?>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <!-- Sözleşmeler Hukuku -->
            <div class="premium-card bg-surface-container-lowest border border-outline-variant p-8 flex flex-col h-full rounded-lg">
                <div class="text-secondary mb-6">
                    <span class="material-symbols-outlined text-4xl">description</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'Sözleşmeler Hukuku', 'justice-distinction' ); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8 flex-grow">
                    <?php esc_html_e( 'Uluslararası ve yerel her türlü ticari sözleşmenin hazırlanması, incelenmesi ve risk analizlerinin yapılması.', 'justice-distinction' ); ?>
                </p>
                <a class="inline-flex items-center gap-2 text-secondary font-label-caps text-label-caps group" href="#">
                    <?php esc_html_e( 'Detaylı Bilgi', 'justice-distinction' ); ?>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <!-- Tüketici Hukuku -->
            <div class="premium-card bg-surface-container-lowest border border-outline-variant p-8 flex flex-col h-full rounded-lg">
                <div class="text-secondary mb-6">
                    <span class="material-symbols-outlined text-4xl">shopping_bag</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'Tüketici Hukuku', 'justice-distinction' ); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8 flex-grow">
                    <?php esc_html_e( 'Tüketici Hakem Heyeti ve mahkemelerindeki uyuşmazlıklar, ayıplı mal ve hizmet davaları süreç yönetimi.', 'justice-distinction' ); ?>
                </p>
                <a class="inline-flex items-center gap-2 text-secondary font-label-caps text-label-caps group" href="#">
                    <?php esc_html_e( 'Detaylı Bilgi', 'justice-distinction' ); ?>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <!-- Miras Hukuku -->
            <div class="premium-card bg-surface-container-lowest border border-outline-variant p-8 flex flex-col h-full rounded-lg">
                <div class="text-secondary mb-6">
                    <span class="material-symbols-outlined text-4xl">history_edu</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'Miras Hukuku', 'justice-distinction' ); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8 flex-grow">
                    <?php esc_html_e( 'Vasiyetname hazırlama, miras paylaşımı, tenkis davaları ve ortaklığın giderilmesi süreçlerinde hukuki rehberlik.', 'justice-distinction' ); ?>
                </p>
                <a class="inline-flex items-center gap-2 text-secondary font-label-caps text-label-caps group" href="#">
                    <?php esc_html_e( 'Detaylı Bilgi', 'justice-distinction' ); ?>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-section-padding bg-primary-container text-on-primary">
        <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center">
            <h2 class="font-headline-md text-headline-md mb-6"><?php esc_html_e( 'Hukuki Sorunlarınız İçin Profesyonel Çözümler', 'justice-distinction' ); ?></h2>
            <p class="font-body-lg text-body-lg text-on-primary-container max-w-2xl mx-auto mb-10">
                <?php esc_html_e( 'Sizlere en iyi hukuki hizmeti sunmak için buradayız. Detaylı danışmanlık almak için hemen bir randevu oluşturun.', 'justice-distinction' ); ?>
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="<?php echo esc_url( home_url( '/appointment' ) ); ?>" class="inline-block bg-secondary text-on-secondary px-8 py-4 rounded-lg font-label-caps text-label-caps hover:bg-secondary-fixed transition-all"><?php esc_html_e( 'Online Randevu Al', 'justice-distinction' ); ?></a>
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="inline-block border border-on-primary-container text-on-primary px-8 py-4 rounded-lg font-label-caps text-label-caps hover:bg-on-primary-container hover:text-primary-container transition-all"><?php esc_html_e( 'İletişime Geç', 'justice-distinction' ); ?></a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
