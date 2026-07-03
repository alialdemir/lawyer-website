<!-- Contact Section (Homepage) -->
<section class="py-section-padding bg-surface-container" id="contact">
    <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <div class="flex flex-col lg:flex-row gap-gutter">
            <div class="w-full lg:w-1/2 bg-white p-12 rounded-lg shadow-sm">
                <h2 class="font-headline-md text-headline-md mb-stack-lg"><?php esc_html_e( 'Hukuki Danışmanlık Talebi', 'justice-distinction' ); ?></h2>
                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                        <div>
                            <label class="font-label-caps text-secondary block mb-2"><?php esc_html_e( 'ADINIZ SOYADINIZ', 'justice-distinction' ); ?></label>
                            <input class="w-full border-0 border-b border-outline-variant focus:ring-0 focus:border-secondary transition-colors py-3 px-0 bg-transparent" placeholder="<?php echo esc_attr__( 'Örn: Ahmet Yılmaz', 'justice-distinction' ); ?>" type="text">
                        </div>
                        <div>
                            <label class="font-label-caps text-secondary block mb-2"><?php esc_html_e( 'E-POSTA ADRESİNİZ', 'justice-distinction' ); ?></label>
                            <input class="w-full border-0 border-b border-outline-variant focus:ring-0 focus:border-secondary transition-colors py-3 px-0 bg-transparent" placeholder="<?php echo esc_attr__( 'ahmet@example.com', 'justice-distinction' ); ?>" type="email">
                        </div>
                    </div>
                    <div>
                        <label class="font-label-caps text-secondary block mb-2"><?php esc_html_e( 'KONU', 'justice-distinction' ); ?></label>
                        <select class="w-full border-0 border-b border-outline-variant focus:ring-0 focus:border-secondary transition-colors py-3 px-0 bg-transparent">
                            <option><?php esc_html_e( 'Danışmanlık Randevusu', 'justice-distinction' ); ?></option>
                            <option><?php esc_html_e( 'Dava Takibi', 'justice-distinction' ); ?></option>
                            <option><?php esc_html_e( 'Şirket Danışmanlığı', 'justice-distinction' ); ?></option>
                            <option><?php esc_html_e( 'Diğer', 'justice-distinction' ); ?></option>
                        </select>
                    </div>
                    <div>
                        <label class="font-label-caps text-secondary block mb-2"><?php esc_html_e( 'MESAJINIZ', 'justice-distinction' ); ?></label>
                        <textarea class="w-full border-0 border-b border-outline-variant focus:ring-0 focus:border-secondary transition-colors py-3 px-0 bg-transparent" placeholder="<?php echo esc_attr__( 'Hukuki meselenizi kısaca özetleyin...', 'justice-distinction' ); ?>" rows="4"></textarea>
                    </div>
                    <button class="w-full py-4 bg-primary text-white font-label-caps rounded-lg hover:bg-secondary transition-all shadow-lg shadow-primary/10" type="submit"><?php esc_html_e( 'MESAJI GÖNDER', 'justice-distinction' ); ?></button>
                </form>
            </div>
            <div class="w-full lg:w-1/2 flex flex-col justify-between">
                <div>
                    <h2 class="font-headline-md text-headline-md mb-8"><?php esc_html_e( 'Ofisimiz', 'justice-distinction' ); ?></h2>
                    <div class="space-y-6 mb-12">
                        <div class="flex items-start gap-6">
                            <span class="material-symbols-outlined text-secondary">location_on</span>
                            <p class="font-body-md"><?php esc_html_e( 'Levent, Büyükdere Cd. No:199, Wyndham Grand Plaza Kat:14, 34394 Şişli/İstanbul', 'justice-distinction' ); ?></p>
                        </div>
                        <div class="flex items-start gap-6">
                            <span class="material-symbols-outlined text-secondary">call</span>
                            <p class="font-body-md">+90 555 013 06 78</p>
                        </div>
                        <div class="flex items-start gap-6">
                            <span class="material-symbols-outlined text-secondary">mail</span>
                            <p class="font-body-md">info@musamsamedunaldi.av.tr</p>
                        </div>
                    </div>
                </div>
                <div class="h-64 bg-surface-dim rounded-lg overflow-hidden grayscale hover:grayscale-0 transition-all duration-700 border border-outline-variant"></div>
            </div>
        </div>
    </div>
</section>
