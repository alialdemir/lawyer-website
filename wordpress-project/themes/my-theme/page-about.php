<?php
/**
 * Template Name: About Page
 *
 * @package Justice_Distinction
 */

get_header(); ?>

<main>
    <!-- Hero Section / Biography -->
    <section class="px-margin-mobile md:px-margin-desktop py-section-padding max-w-container-max mx-auto overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter items-center">
            <div class="md:col-span-7 space-y-stack-lg">
                <span class="text-secondary font-label-caps text-label-caps uppercase tracking-widest"><?php esc_html_e( 'Kıdemli Avukat & Danışman', 'justice-distinction' ); ?></span>
                <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary">
                    <?php esc_html_e( 'Hukukta', 'justice-distinction' ); ?> <span class="italic"><?php esc_html_e( 'Kararlılık', 'justice-distinction' ); ?></span>,<br><?php esc_html_e( 'Çözümde', 'justice-distinction' ); ?> <span class="italic text-secondary"><?php esc_html_e( 'Hassasiyet', 'justice-distinction' ); ?></span>.
                </h1>
                <div class="space-y-stack-md text-on-surface-variant font-body-lg text-body-lg max-w-2xl">
                    <p><?php esc_html_e( 'Avukat Mustafa Samed Ünaldı, modern hukuk dünyasının karmaşık yapısında müvekkillerine stratejik ve çözüm odaklı danışmanlık sunmaktadır. Kariyeri boyunca adaletin tecellisi ve müvekkil haklarının korunması prensibiyle hareket etmiştir.', 'justice-distinction' ); ?></p>
                    <p><?php esc_html_e( 'Disiplinler arası yaklaşımı ve analitik düşünce yapısıyla, özellikle Ticaret Hukuku ve Gayrimenkul Hukuku alanlarında derinlemesine uzmanlık geliştirmiştir. Her davayı bir strateji mimarisi olarak gören Ünaldı, akademik birikimini pratik saha tecrübesiyle harmanlamaktadır.', 'justice-distinction' ); ?></p>
                </div>
            </div>
            <div class="md:col-span-5 relative">
                <div class="aspect-[4/5] rounded-lg overflow-hidden border border-outline-variant relative z-10">
                    <img class="w-full h-full object-cover" src="<?php echo esc_url( get_theme_mod( 'jd_about_portrait', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCqKYT8zSRd6BjI6OKjhwM3-F90V80xqobdJGRj6o0VTGa-LkpH3B9STeJ1qO5QI1QK9_hh9Q6kjl4PT-3tOnsBcmI-7l7OZ_lEtgStlQ9jpXiWCR-3BtJP5c1vy4wXBcBO410P-OQRtQ40_5Fe2BQ6e-X_AY9jXFptSc6UBXOn10GMAcXTtHCILIdUxDzz8cj9WHPE0UPRNSsYaIWceUKvIdQ5JXMEj_F86Ot8xsEH-bCOphcOzJD5' ) ); ?>" alt="">
                </div>
                <div class="absolute -bottom-8 -right-8 w-64 h-64 border-2 border-secondary/20 rounded-lg -z-0"></div>
                <div class="absolute -top-8 -left-8 w-32 h-32 bg-secondary/5 rounded-full blur-3xl -z-0"></div>
            </div>
        </div>
    </section>

    <!-- Mission Vision Values -->
    <section class="bg-surface-container-low py-section-padding">
        <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div class="p-stack-lg bg-surface border border-outline-variant rounded-lg premium-card-hover transition-all duration-300">
                    <span class="material-symbols-outlined text-secondary mb-stack-md" style="font-size: 40px;">gavel</span>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-stack-sm"><?php esc_html_e( 'Misyonumuz', 'justice-distinction' ); ?></h3>
                    <p class="font-body-md text-body-md text-on-surface-variant"><?php esc_html_e( 'Hukukun üstünlüğünü her koşulda savunarak, müvekkillerimizin haklarını uluslararası standartlarda korumak ve güvene dayalı uzun vadeli çözüm ortaklıkları kurmaktık.', 'justice-distinction' ); ?></p>
                </div>
                <div class="p-stack-lg bg-surface border border-outline-variant rounded-lg premium-card-hover transition-all duration-300">
                    <span class="material-symbols-outlined text-secondary mb-stack-md" style="font-size: 40px;">visibility</span>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-stack-sm"><?php esc_html_e( 'Vizyonumuz', 'justice-distinction' ); ?></h3>
                    <p class="font-body-md text-body-md text-on-surface-variant"><?php esc_html_e( 'Dijitalleşen dünyada modern hukuk pratiklerine öncülük ederek, Türkiye\'nin en prestijli ve güvenilir butik hukuk ofislerinden biri olma konumumuzu sürdürmek.', 'justice-distinction' ); ?></p>
                </div>
                <div class="p-stack-lg bg-surface border border-outline-variant rounded-lg premium-card-hover transition-all duration-300">
                    <span class="material-symbols-outlined text-secondary mb-stack-md" style="font-size: 40px;">verified_user</span>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-stack-sm"><?php esc_html_e( 'Değerlerimiz', 'justice-distinction' ); ?></h3>
                    <p class="font-body-md text-body-md text-on-surface-variant"><?php esc_html_e( 'Şeffaflık, profesyonel etik değerlere bağlılık, sürekli gelişim ve sonuç odaklılık temel taşlarımızı oluşturur. Her vakaya mutlak gizlilik prensibiyle yaklaşırız.', 'justice-distinction' ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Education & Experience Timeline -->
    <section class="px-margin-mobile md:px-margin-desktop py-section-padding max-w-container-max mx-auto">
        <div class="text-center mb-section-padding">
            <span class="text-secondary font-label-caps text-label-caps uppercase tracking-widest block mb-stack-sm"><?php esc_html_e( 'Kariyer Yolculuğu', 'justice-distinction' ); ?></span>
            <h2 class="font-display-lg text-headline-md md:text-headline-md text-primary"><?php esc_html_e( 'Eğitim ve Deneyim', 'justice-distinction' ); ?></h2>
        </div>
        <div class="relative max-w-4xl mx-auto">
            <div class="absolute left-0 md:left-1/2 top-0 bottom-0 w-px bg-outline-variant md:-translate-x-1/2"></div>
            <div class="space-y-section-padding relative">
                <!-- Education -->
                <div class="relative flex flex-col md:flex-row items-start md:items-center">
                    <div class="md:w-1/2 md:pr-stack-lg text-left md:text-right pl-8 md:pl-0">
                        <span class="font-label-caps text-label-caps text-secondary block mb-2">2016 - 2020</span>
                        <h4 class="font-headline-sm text-headline-sm text-primary"><?php esc_html_e( 'Hukuk Lisansı', 'justice-distinction' ); ?></h4>
                        <p class="font-body-md text-body-md text-on-surface-variant"><?php esc_html_e( 'İstanbul Üniversitesi Hukuk Fakültesi', 'justice-distinction' ); ?></p>
                        <p class="text-sm text-on-surface-variant/70 mt-1 italic"><?php esc_html_e( 'Onur Derecesiyle Mezuniyet', 'justice-distinction' ); ?></p>
                    </div>
                    <div class="absolute left-0 md:left-1/2 w-4 h-4 bg-secondary rounded-full md:-translate-x-1/2 ring-8 ring-surface shadow-sm"></div>
                    <div class="md:w-1/2"></div>
                </div>
                <!-- Staj -->
                <div class="relative flex flex-col md:flex-row items-start md:items-center">
                    <div class="md:w-1/2"></div>
                    <div class="absolute left-0 md:left-1/2 w-4 h-4 bg-secondary rounded-full md:-translate-x-1/2 ring-8 ring-surface shadow-sm"></div>
                    <div class="md:w-1/2 md:pl-stack-lg pl-8">
                        <span class="font-label-caps text-label-caps text-secondary block mb-2">2020 - 2021</span>
                        <h4 class="font-headline-sm text-headline-sm text-primary"><?php esc_html_e( 'Yasal Staj', 'justice-distinction' ); ?></h4>
                        <p class="font-body-md text-body-md text-on-surface-variant"><?php esc_html_e( 'Önde Gelen Bir Hukuk Ofisi - Kayseri Barosu', 'justice-distinction' ); ?></p>
                        <p class="text-sm text-on-surface-variant/70 mt-1"><?php esc_html_e( 'Kurumsal Hukuk ve Tahkim Departmanı', 'justice-distinction' ); ?></p>
                    </div>
                </div>
                <!-- Kurucu Avukat -->
                <div class="relative flex flex-col md:flex-row items-start md:items-center">
                    <div class="md:w-1/2 md:pr-stack-lg text-left md:text-right pl-8 md:pl-0">
                        <span class="font-label-caps text-label-caps text-secondary block mb-2">2021 - Günümüz</span>
                        <h4 class="font-headline-sm text-headline-sm text-primary"><?php esc_html_e( 'Kurucu Avukat', 'justice-distinction' ); ?></h4>
                        <p class="font-body-md text-body-md text-on-surface-variant"><?php esc_html_e( 'Av. Mustafa Samed Ünaldı Hukuk Bürosu', 'justice-distinction' ); ?></p>
                        <p class="text-sm text-on-surface-variant/70 mt-1 italic"><?php esc_html_e( 'Ticari ve Bireysel Hukuki Danışmanlık', 'justice-distinction' ); ?></p>
                    </div>
                    <div class="absolute left-0 md:left-1/2 w-4 h-4 bg-secondary rounded-full md:-translate-x-1/2 ring-8 ring-surface shadow-sm"></div>
                    <div class="md:w-1/2"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Photo Gallery -->
    <section class="bg-surface-container-highest py-section-padding">
        <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-stack-md h-[600px]">
                <div class="md:col-span-2 md:row-span-2 rounded-lg overflow-hidden border border-outline-variant">
                    <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" src="<?php echo esc_url( get_theme_mod( 'jd_gallery_1', 'https://lh3.googleusercontent.com/aida-public/AB6AXuDb0mjfwWYK1Y2ORNQ76VbkpY6YLtAqDi0XWly8twP6XmZFiBQtmO4w4ymvP2LwIA3QD9uZ7g3aG4yMSBYGcXVogmo1PxYs4piSSyJ7P9b_DQcMpLfGn3K1CctjUeXDZghp7DrrZlaE3T9vFZaMyQLVHfshm6NOhyWpV_-UAq_OCFZRRJh4Gf82_ui8_Z53P-Pz1vAFDWVZts1wU2fqG4b9m1pg6FhHJXdckgh5jo0AUtEaiTiYq49P' ) ); ?>" alt="">
                </div>
                <div class="rounded-lg overflow-hidden border border-outline-variant">
                    <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" src="<?php echo esc_url( get_theme_mod( 'jd_gallery_2', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCQKAGsvQpHsl_pNBkP_6rmt0oTgQU93F-mH8p_7maDcdILwU9_A325Oa1xvp_4pidVfIf97t2llEVvhdtF-hwLZcu0rzu8oxTiJMgH24PvN1_zH7uUOutjKs0KxgOITti6qWBSrtXALFtTZtUfZ2Y9OCtf6XU3YcCFjTwtErTCr3w2hijs2HoSgMLSVjO-P4SbnE1p55IhjAcYAR4D3TtWnfVHRQi6E6iO05uiUcLcqHBKBQP8iFar' ) ); ?>" alt="">
                </div>
                <div class="rounded-lg overflow-hidden border border-outline-variant">
                    <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" src="<?php echo esc_url( get_theme_mod( 'jd_gallery_3', 'https://lh3.googleusercontent.com/aida-public/AB6AXuC4lUgap0DaLr8-H8VnVyeIVEkFh7be-y9FF_GWQrrttJbCC8QfAvU_Lz_SBsXxtSHNBga6-F4V_keUpa4RUc0HrRBiJrCgCIwxvrzG54ttW4ZjuwdAbPYMXhF_zpEiR5zy7z7gognBMw8yFdrLOEFsLlFDJuI88jZKe110YPvUR6GPbpgwvwfMKwdhBMofKWF_XHF42_N9UyJJW9NtQzPVHMHTsS_2-osT9hwhd5mSrsOgyuJoy0_W' ) ); ?>" alt="">
                </div>
                <div class="md:col-span-2 rounded-lg overflow-hidden border border-outline-variant">
                    <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" src="<?php echo esc_url( get_theme_mod( 'jd_gallery_4', 'https://lh3.googleusercontent.com/aida-public/AB6AXuALOGGDfTHZf2HhYAZk4hECEEAuCpRghnBsRM1fkJNv8wYKRQhUYXn-1QQKMzwYjp0dk7EjhrHdvcB5m-Z60xoSt5UgSxaT2rsRSs94Kk3WxAzZdjwLZU6_TD1hPCifHznY7Gnz4yjHlMcpcDdQJ-dSxh60YNVODQ_ThCtdOPJ9Ulco1nu9brXxEYMZqklha4I7iZ3Y7bJLm_Sdt043Cm567DrKm5KpuxIn4eQHAhVzbyxWr6G32Itl' ) ); ?>" alt="">
                </div>
            </div>
        </div>
    </section>

    <!-- Certifications & Memberships -->
    <section class="px-margin-mobile md:px-margin-desktop py-section-padding max-w-container-max mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter items-center">
            <div class="md:col-span-4 mb-stack-lg md:mb-0">
                <h2 class="font-headline-md text-headline-md text-primary mb-stack-md"><?php esc_html_e( 'Sertifikalar ve Üyelikler', 'justice-distinction' ); ?></h2>
                <p class="font-body-md text-body-md text-on-surface-variant"><?php esc_html_e( 'Sürekli mesleki gelişim ve yerel/uluslararası ağlar ile müvekkillerimize en güncel hukuki hizmeti sunuyoruz.', 'justice-distinction' ); ?></p>
            </div>
            <div class="md:col-span-8 grid grid-cols-2 md:grid-cols-3 gap-gutter">
                <div class="text-center p-stack-md">
                    <span class="material-symbols-outlined text-outline-variant text-4xl block mb-2">account_balance</span>
                    <p class="font-label-caps text-label-caps text-primary"><?php esc_html_e( 'Kayseri Barosu', 'justice-distinction' ); ?></p>
                </div>
                <div class="text-center p-stack-md">
                    <span class="material-symbols-outlined text-outline-variant text-4xl block mb-2">public</span>
                    <p class="font-label-caps text-label-caps text-primary"><?php esc_html_e( 'Uluslararası Barolar Birliği', 'justice-distinction' ); ?></p>
                </div>
                <div class="text-center p-stack-md">
                    <span class="material-symbols-outlined text-outline-variant text-4xl block mb-2">workspace_premium</span>
                    <p class="font-label-caps text-label-caps text-primary"><?php esc_html_e( 'Veri Koruma Sertifikası', 'justice-distinction' ); ?></p>
                </div>
                <div class="text-center p-stack-md">
                    <span class="material-symbols-outlined text-outline-variant text-4xl block mb-2">handshake</span>
                    <p class="font-label-caps text-label-caps text-primary"><?php esc_html_e( 'Arabuluculuk Eğitimi', 'justice-distinction' ); ?></p>
                </div>
                <div class="text-center p-stack-md">
                    <span class="material-symbols-outlined text-outline-variant text-4xl block mb-2">language</span>
                    <p class="font-label-caps text-label-caps text-primary"><?php esc_html_e( 'Hukuki İngilizce', 'justice-distinction' ); ?></p>
                </div>
                <div class="text-center p-stack-md">
                    <span class="material-symbols-outlined text-outline-variant text-4xl block mb-2">gavel</span>
                    <p class="font-label-caps text-label-caps text-primary"><?php esc_html_e( 'Tahkim Uzmanlığı', 'justice-distinction' ); ?></p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
