<?php
/**
 * Template Name: Contact Page
 *
 * @package Justice_Distinction
 */

get_header(); ?>

<main>
    <!-- Hero Section -->
    <section class="relative pt-24 pb-12 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
            <div class="md:col-span-8">
                <span class="text-secondary font-label-caps text-label-caps tracking-widest uppercase mb-4 block"><?php esc_html_e( 'Bize Ulaşın', 'justice-distinction' ); ?></span>
                <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-6">
                    <?php esc_html_e( 'Hukuki Sorunlarınız İçin', 'justice-distinction' ); ?> <br> <?php esc_html_e( 'Profesyonel Çözümler.', 'justice-distinction' ); ?>
                </h1>
                <p class="text-body-lg font-body-lg text-on-surface-variant max-w-2xl">
                    <?php esc_html_e( 'Adalet arayışınızda yanınızdayız. Ofisimizle iletişime geçerek randevu alabilir veya hukuki danışmanlık talebinde bulunabilirsiniz.', 'justice-distinction' ); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Grid (Bento Style) -->
    <section class="py-12 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            <!-- Contact Info Cards -->
            <div class="md:col-span-5 flex flex-col gap-8">
                <!-- Address Card -->
                <div class="bg-surface-container-low p-8 border border-outline-variant group hover:border-secondary transition-all duration-500">
                    <div class="flex items-start gap-4">
                        <span class="material-symbols-outlined text-secondary text-4xl">location_on</span>
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary mb-2"><?php esc_html_e( 'Ofis Adresi', 'justice-distinction' ); ?></h3>
                            <p class="text-on-surface-variant leading-relaxed">
                                <?php esc_html_e( 'Adalet Mahallesi, Hukuk Plaza', 'justice-distinction' ); ?> <br>
                                <?php esc_html_e( 'Kat: 12 No: 45, Çankaya', 'justice-distinction' ); ?> <br>
                                <?php esc_html_e( 'Ankara, Türkiye', 'justice-distinction' ); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Direct Contact -->
                <div class="bg-surface-container-low p-8 border border-outline-variant hover:border-secondary transition-all duration-500">
                    <div class="grid grid-cols-1 gap-6">
                        <div class="flex items-center gap-4 group">
                            <span class="material-symbols-outlined text-secondary text-2xl">call</span>
                            <div>
                                <p class="text-label-caps font-label-caps text-on-surface-variant"><?php esc_html_e( 'Telefon', 'justice-distinction' ); ?></p>
                                <a class="text-body-lg font-semibold hover:text-secondary transition-colors" href="tel:+905550130678">+90 555 013 06 78</a>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 group">
                            <span class="material-symbols-outlined text-secondary text-2xl">mail</span>
                            <div>
                                <p class="text-label-caps font-label-caps text-on-surface-variant"><?php esc_html_e( 'E-Posta', 'justice-distinction' ); ?></p>
                                <a class="text-body-lg font-semibold hover:text-secondary transition-colors" href="mailto:info@musaunaldilaw.com">info@musaunaldilaw.com</a>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 group">
                            <span class="material-symbols-outlined text-secondary text-2xl">chat</span>
                            <div>
                                <p class="text-label-caps font-label-caps text-on-surface-variant"><?php esc_html_e( 'WhatsApp', 'justice-distinction' ); ?></p>
                                <a class="text-body-lg font-semibold hover:text-secondary transition-colors" href="https://wa.me/905550130678" target="_blank">+90 555 013 06 78</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Working Hours -->
                <div class="bg-primary-container text-on-primary-container p-8">
                    <h3 class="font-headline-sm text-headline-sm text-white mb-6"><?php esc_html_e( 'Çalışma Saatleri', 'justice-distinction' ); ?></h3>
                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-on-primary-container/20 pb-2">
                            <span class="font-label-caps"><?php esc_html_e( 'Pazartesi - Cuma', 'justice-distinction' ); ?></span>
                            <span>09:00 - 18:00</span>
                        </div>
                        <div class="flex justify-between border-b border-on-primary-container/20 pb-2">
                            <span class="font-label-caps"><?php esc_html_e( 'Cumartesi', 'justice-distinction' ); ?></span>
                            <span>10:00 - 14:00</span>
                        </div>
                        <div class="flex justify-between text-secondary-fixed-dim">
                            <span class="font-label-caps"><?php esc_html_e( 'Pazar', 'justice-distinction' ); ?></span>
                            <span class="italic text-sm"><?php esc_html_e( 'Randevu ile', 'justice-distinction' ); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="md:col-span-7 bg-white p-8 md:p-12 border border-outline-variant shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-secondary/5 rounded-bl-full pointer-events-none"></div>
                <h2 class="font-headline-md text-headline-md text-primary mb-8"><?php esc_html_e( 'Danışmanlık Formu', 'justice-distinction' ); ?></h2>
                <form class="space-y-8" id="contactForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="relative">
                            <input class="block w-full px-0 py-2 bg-transparent border-0 border-b border-outline-variant focus:ring-0 focus:border-secondary transition-all peer text-body-md" id="name" placeholder=" " type="text">
                            <label class="absolute left-0 top-2 text-on-surface-variant font-label-caps text-label-caps pointer-events-none transition-all duration-300" for="name"><?php esc_html_e( 'Adınız Soyadınız', 'justice-distinction' ); ?></label>
                        </div>
                        <div class="relative">
                            <input class="block w-full px-0 py-2 bg-transparent border-0 border-b border-outline-variant focus:ring-0 focus:border-secondary transition-all peer text-body-md" id="email" placeholder=" " type="email">
                            <label class="absolute left-0 top-2 text-on-surface-variant font-label-caps text-label-caps pointer-events-none transition-all duration-300" for="email"><?php esc_html_e( 'E-Posta Adresiniz', 'justice-distinction' ); ?></label>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="relative">
                            <input class="block w-full px-0 py-2 bg-transparent border-0 border-b border-outline-variant focus:ring-0 focus:border-secondary transition-all peer text-body-md" id="phone" placeholder=" " type="tel">
                            <label class="absolute left-0 top-2 text-on-surface-variant font-label-caps text-label-caps pointer-events-none transition-all duration-300" for="phone"><?php esc_html_e( 'Telefon Numaranız', 'justice-distinction' ); ?></label>
                        </div>
                        <div class="relative">
                            <select class="block w-full px-0 py-2 bg-transparent border-0 border-b border-outline-variant focus:ring-0 focus:border-secondary transition-all peer text-body-md appearance-none" id="subject">
                                <option disabled selected value=""></option>
                                <option value="ceza"><?php esc_html_e( 'Ceza Hukuku', 'justice-distinction' ); ?></option>
                                <option value="aile"><?php esc_html_e( 'Aile ve Boşanma Hukuku', 'justice-distinction' ); ?></option>
                                <option value="ticaret"><?php esc_html_e( 'Ticaret ve Şirketler Hukuku', 'justice-distinction' ); ?></option>
                                <option value="is"><?php esc_html_e( 'İş Hukuku', 'justice-distinction' ); ?></option>
                                <option value="diger"><?php esc_html_e( 'Diğer', 'justice-distinction' ); ?></option>
                            </select>
                            <label class="absolute left-0 top-2 text-on-surface-variant font-label-caps text-label-caps pointer-events-none transition-all duration-300" for="subject"><?php esc_html_e( 'İlgili Alan', 'justice-distinction' ); ?></label>
                            <span class="material-symbols-outlined absolute right-0 top-2 text-on-surface-variant pointer-events-none">expand_more</span>
                        </div>
                    </div>
                    <div class="relative">
                        <textarea class="block w-full px-0 py-2 bg-transparent border-0 border-b border-outline-variant focus:ring-0 focus:border-secondary transition-all peer text-body-md resize-none" id="message" placeholder=" " rows="4"></textarea>
                        <label class="absolute left-0 top-2 text-on-surface-variant font-label-caps text-label-caps pointer-events-none transition-all duration-300" for="message"><?php esc_html_e( 'Mesajınız / Hukuki Sorunuz', 'justice-distinction' ); ?></label>
                    </div>
                    <div class="flex items-center gap-3">
                        <input class="w-4 h-4 text-secondary border-outline-variant rounded focus:ring-secondary" id="kvkk" type="checkbox">
                        <label class="text-sm text-on-surface-variant" for="kvkk">
                            <a class="underline hover:text-secondary" href="#"><?php esc_html_e( 'KVKK Aydınlatma Metni', 'justice-distinction' ); ?></a>'ni <?php esc_html_e( 'okudum ve kabul ediyorum.', 'justice-distinction' ); ?>
                        </label>
                    </div>
                    <button class="w-full md:w-auto px-12 py-4 bg-primary text-on-primary font-label-caps text-label-caps hover:bg-secondary transition-all duration-300 flex items-center justify-center gap-2 group" type="submit">
                        <?php esc_html_e( 'Gönder', 'justice-distinction' ); ?>
                        <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="pt-12">
        <div class="w-full h-[500px] bg-surface-container relative group overflow-hidden">
            <div class="w-full h-full grayscale hover:grayscale-0 transition-all duration-1000">
                <div class="w-full h-full bg-cover bg-center" style="background-image: url('/wp-content/themes/my-theme/assets/images/kayseri.png')"></div>
            </div>
            <div class="absolute inset-0 bg-primary/10 pointer-events-none"></div>
            <div class="absolute bottom-12 left-1/2 -translate-x-1/2 bg-white/90 backdrop-blur px-8 py-4 border border-outline shadow-xl flex items-center gap-4">
                <span class="material-symbols-outlined text-secondary">location_on</span>
                <span class="font-label-caps text-label-caps text-primary"><?php esc_html_e( 'Konumu Google Haritalar\'da Gör', 'justice-distinction' ); ?></span>
            </div>
        </div>
    </section>

    <!-- Social Media Grid -->
    <section class="py-section-padding px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-12"><?php esc_html_e( 'Bizi Sosyal Medyada Takip Edin', 'justice-distinction' ); ?></h3>
        <div class="flex flex-wrap justify-center gap-8">
            <a class="group flex flex-col items-center gap-3" href="#">
                <div class="w-16 h-16 rounded-full border border-outline-variant flex items-center justify-center group-hover:border-secondary group-hover:bg-secondary/5 transition-all duration-300">
                    <span class="material-symbols-outlined text-secondary text-2xl">public</span>
                </div>
                <span class="font-label-caps text-label-caps text-on-surface-variant group-hover:text-secondary transition-colors"><?php esc_html_e( 'LinkedIn', 'justice-distinction' ); ?></span>
            </a>
            <a class="group flex flex-col items-center gap-3" href="#">
                <div class="w-16 h-16 rounded-full border border-outline-variant flex items-center justify-center group-hover:border-secondary group-hover:bg-secondary/5 transition-all duration-300">
                    <span class="material-symbols-outlined text-secondary text-2xl">photo_camera</span>
                </div>
                <span class="font-label-caps text-label-caps text-on-surface-variant group-hover:text-secondary transition-colors"><?php esc_html_e( 'Instagram', 'justice-distinction' ); ?></span>
            </a>
            <a class="group flex flex-col items-center gap-3" href="#">
                <div class="w-16 h-16 rounded-full border border-outline-variant flex items-center justify-center group-hover:border-secondary group-hover:bg-secondary/5 transition-all duration-300">
                    <span class="material-symbols-outlined text-secondary text-2xl">share</span>
                </div>
                <span class="font-label-caps text-label-caps text-on-surface-variant group-hover:text-secondary transition-colors"><?php esc_html_e( 'X / Twitter', 'justice-distinction' ); ?></span>
            </a>
        </div>
    </section>
</main>

<script>
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = contactForm.querySelector('button');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">progress_activity</span> <?php echo esc_html__( 'Gönderiliyor...', 'justice-distinction' ); ?>';
            btn.classList.add('opacity-70', 'pointer-events-none');
            setTimeout(() => {
                btn.innerHTML = '<span class="material-symbols-outlined">check_circle</span> <?php echo esc_html__( 'Gönderildi', 'justice-distinction' ); ?>';
                btn.classList.replace('bg-primary', 'bg-green-600');
                contactForm.reset();
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.classList.replace('bg-green-600', 'bg-primary');
                    btn.classList.remove('opacity-70', 'pointer-events-none');
                }, 3000);
            }, 1500);
        });
    }
</script>

<?php get_footer(); ?>
