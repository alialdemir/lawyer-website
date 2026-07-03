<?php
/**
 * Template Name: Online Appointment
 *
 * @package Justice_Distinction
 */

get_header(); ?>

<main class="min-h-screen py-section-padding px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <!-- Header Section -->
    <header class="mb-24 text-center max-w-3xl mx-auto">
        <span class="font-label-caps text-secondary mb-4 block"><?php esc_html_e( 'HUKUKİ DANIŞMANLIK', 'justice-distinction' ); ?></span>
        <h1 class="font-display-lg text-display-lg text-primary mb-6"><?php esc_html_e( 'Online Randevu', 'justice-distinction' ); ?></h1>
        <p class="text-body-lg text-on-surface-variant"><?php esc_html_e( 'Profesyonel hukuki destek almak için size en uygun zamanı seçin. Danışmanlık görüşmeleri ofisimizde veya online olarak gerçekleştirilebilir.', 'justice-distinction' ); ?></p>
    </header>

    <!-- Stepper Component -->
    <div class="max-w-4xl mx-auto mb-16">
        <div class="flex justify-between items-center relative">
            <div class="absolute top-1/2 left-0 w-full h-[1px] bg-outline-variant -z-10"></div>
            <div class="flex flex-col items-center bg-surface px-4">
                <div class="w-10 h-10 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-bold mb-2 transition-colors" id="step-1-circle">1</div>
                <span class="font-label-caps text-secondary"><?php esc_html_e( 'Hizmet Seçimi', 'justice-distinction' ); ?></span>
            </div>
            <div class="flex flex-col items-center bg-surface px-4">
                <div class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold mb-2 transition-colors" id="step-2-circle">2</div>
                <span class="font-label-caps text-on-surface-variant"><?php esc_html_e( 'Zaman Dilimi', 'justice-distinction' ); ?></span>
            </div>
            <div class="flex flex-col items-center bg-surface px-4">
                <div class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold mb-2 transition-colors" id="step-3-circle">3</div>
                <span class="font-label-caps text-on-surface-variant"><?php esc_html_e( 'Kişisel Bilgiler', 'justice-distinction' ); ?></span>
            </div>
            <div class="flex flex-col items-center bg-surface px-4">
                <div class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold mb-2 transition-colors" id="step-4-circle">4</div>
                <span class="font-label-caps text-on-surface-variant"><?php esc_html_e( 'Onay', 'justice-distinction' ); ?></span>
            </div>
        </div>
    </div>

    <!-- Multi-Step Form Container -->
    <div class="max-w-5xl mx-auto bg-surface-container-lowest border border-outline-variant p-8 md:p-12 relative overflow-hidden">
        <!-- Step 1: Service Type -->
        <div class="step-transition" id="step-1">
            <h2 class="font-headline-md text-headline-md text-primary mb-8"><?php esc_html_e( 'Hizmet Türünü Belirleyin', 'justice-distinction' ); ?></h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <button class="text-left p-6 border border-outline-variant hover:border-secondary transition-all group" onclick="nextStep(2)">
                    <span class="material-symbols-outlined text-secondary text-3xl mb-4 group-hover:scale-110 transition-transform">balance</span>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-2"><?php esc_html_e( 'Hukuki Danışmanlık', 'justice-distinction' ); ?></h3>
                    <p class="text-on-surface-variant text-body-md"><?php esc_html_e( 'Genel hukuki konular, dava süreçleri ve stratejik danışmanlık.', 'justice-distinction' ); ?></p>
                    <div class="mt-4 font-label-caps text-secondary flex items-center">
                        <?php esc_html_e( 'SEÇ', 'justice-distinction' ); ?> <span class="material-symbols-outlined ml-2 text-sm">arrow_forward</span>
                    </div>
                </button>
                <button class="text-left p-6 border border-outline-variant hover:border-secondary transition-all group" onclick="nextStep(2)">
                    <span class="material-symbols-outlined text-secondary text-3xl mb-4 group-hover:scale-110 transition-transform">gavel</span>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-2"><?php esc_html_e( 'Ceza Hukuku Ön Görüşme', 'justice-distinction' ); ?></h3>
                    <p class="text-on-surface-variant text-body-md"><?php esc_html_e( 'Acil durumlar ve ceza yargılaması süreçleri hakkında uzman görüşü.', 'justice-distinction' ); ?></p>
                    <div class="mt-4 font-label-caps text-secondary flex items-center">
                        <?php esc_html_e( 'SEÇ', 'justice-distinction' ); ?> <span class="material-symbols-outlined ml-2 text-sm">arrow_forward</span>
                    </div>
                </button>
                <button class="text-left p-6 border border-outline-variant hover:border-secondary transition-all group" onclick="nextStep(2)">
                    <span class="material-symbols-outlined text-secondary text-3xl mb-4 group-hover:scale-110 transition-transform">corporate_fare</span>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-2"><?php esc_html_e( 'Şirketler Hukuku', 'justice-distinction' ); ?></h3>
                    <p class="text-on-surface-variant text-body-md"><?php esc_html_e( 'Ticari sözleşmeler, şirket kuruluşu ve kurumsal danışmanlık.', 'justice-distinction' ); ?></p>
                    <div class="mt-4 font-label-caps text-secondary flex items-center">
                        <?php esc_html_e( 'SEÇ', 'justice-distinction' ); ?> <span class="material-symbols-outlined ml-2 text-sm">arrow_forward</span>
                    </div>
                </button>
                <button class="text-left p-6 border border-outline-variant hover:border-secondary transition-all group" onclick="nextStep(2)">
                    <span class="material-symbols-outlined text-secondary text-3xl mb-4 group-hover:scale-110 transition-transform">family_restroom</span>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-2"><?php esc_html_e( 'Aile Hukuku', 'justice-distinction' ); ?></h3>
                    <p class="text-on-surface-variant text-body-md"><?php esc_html_e( 'Boşanma, velayet ve miras hukuku kapsamındaki uyuşmazlıklar.', 'justice-distinction' ); ?></p>
                    <div class="mt-4 font-label-caps text-secondary flex items-center">
                        <?php esc_html_e( 'SEÇ', 'justice-distinction' ); ?> <span class="material-symbols-outlined ml-2 text-sm">arrow_forward</span>
                    </div>
                </button>
            </div>
        </div>

        <!-- Step 2: Calendar & Slots -->
        <div class="step-transition hidden" id="step-2">
            <div class="flex flex-col lg:flex-row gap-12">
                <div class="flex-1">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-headline-md text-headline-md text-primary"><?php esc_html_e( 'Tarih Seçimi', 'justice-distinction' ); ?></h2>
                        <div class="flex space-x-2">
                            <button class="p-2 hover:bg-surface-container transition-colors rounded"><span class="material-symbols-outlined">chevron_left</span></button>
                            <span class="font-bold py-2"><?php esc_html_e( 'Ekim 2024', 'justice-distinction' ); ?></span>
                            <button class="p-2 hover:bg-surface-container transition-colors rounded"><span class="material-symbols-outlined">chevron_right</span></button>
                        </div>
                    </div>
                    <div class="calendar-grid text-center font-label-caps text-on-surface-variant mb-4 opacity-70">
                        <div><?php esc_html_e( 'Pzt', 'justice-distinction' ); ?></div><div><?php esc_html_e( 'Sal', 'justice-distinction' ); ?></div><div><?php esc_html_e( 'Çar', 'justice-distinction' ); ?></div><div><?php esc_html_e( 'Per', 'justice-distinction' ); ?></div><div><?php esc_html_e( 'Cum', 'justice-distinction' ); ?></div><div><?php esc_html_e( 'Cmt', 'justice-distinction' ); ?></div><div><?php esc_html_e( 'Paz', 'justice-distinction' ); ?></div>
                    </div>
                    <div class="calendar-grid gap-2">
                        <div class="p-4 border border-outline-variant opacity-30">25</div>
                        <div class="p-4 border border-outline-variant opacity-30">26</div>
                        <div class="p-4 border border-outline-variant opacity-30">27</div>
                        <div class="p-4 border border-outline-variant opacity-30">28</div>
                        <div class="p-4 border border-outline-variant opacity-30">29</div>
                        <div class="p-4 border border-outline-variant opacity-30">30</div>
                        <button class="p-4 border border-outline-variant hover:bg-secondary/10 transition-colors">1</button>
                        <button class="p-4 border border-outline-variant hover:bg-secondary/10 transition-colors">2</button>
                        <button class="p-4 border border-outline-variant hover:bg-secondary/10 transition-colors">3</button>
                        <button class="p-4 border border-outline-variant hover:bg-secondary/10 transition-colors">4</button>
                        <button class="p-4 border border-outline-variant hover:bg-secondary/10 transition-colors">5</button>
                        <button class="p-4 border border-outline-variant bg-secondary text-on-secondary font-bold">6</button>
                        <button class="p-4 border border-outline-variant hover:bg-secondary/10 transition-colors">7</button>
                        <button class="p-4 border border-outline-variant hover:bg-secondary/10 transition-colors">8</button>
                    </div>
                </div>
                <div class="w-full lg:w-64">
                    <h2 class="font-headline-md text-headline-md text-primary mb-6"><?php esc_html_e( 'Saat Seçimi', 'justice-distinction' ); ?></h2>
                    <div class="grid grid-cols-2 lg:grid-cols-1 gap-3">
                        <button class="time-slot p-3 border border-outline-variant text-center transition-all hover:bg-secondary/5" onclick="selectSlot(this)">09:00</button>
                        <button class="time-slot p-3 border border-outline-variant text-center transition-all hover:bg-secondary/5" onclick="selectSlot(this)">10:30</button>
                        <button class="time-slot p-3 border border-outline-variant text-center transition-all hover:bg-secondary/5 bg-surface-container opacity-50 cursor-not-allowed" onclick="selectSlot(this)">13:00</button>
                        <button class="time-slot p-3 border border-outline-variant text-center transition-all hover:bg-secondary/5" onclick="selectSlot(this)">14:30</button>
                        <button class="time-slot p-3 border border-outline-variant text-center transition-all hover:bg-secondary/5" onclick="selectSlot(this)">16:00</button>
                    </div>
                </div>
            </div>
            <div class="mt-12 flex justify-between border-t border-outline-variant pt-8">
                <button class="font-label-caps text-on-surface-variant flex items-center hover:text-primary transition-colors" onclick="nextStep(1)">
                    <span class="material-symbols-outlined mr-2">arrow_back</span> <?php esc_html_e( 'GERİ', 'justice-distinction' ); ?>
                </button>
                <button class="bg-primary text-on-primary px-10 py-3 font-label-caps hover:bg-secondary transition-all" onclick="nextStep(3)"><?php esc_html_e( 'İLERLE', 'justice-distinction' ); ?></button>
            </div>
        </div>

        <!-- Step 3: Client Info -->
        <div class="step-transition hidden" id="step-3">
            <h2 class="font-headline-md text-headline-md text-primary mb-8"><?php esc_html_e( 'Kişisel Bilgiler', 'justice-distinction' ); ?></h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div class="space-y-2">
                    <label class="font-label-caps text-secondary text-[10px]"><?php esc_html_e( 'AD SOYAD', 'justice-distinction' ); ?></label>
                    <input class="w-full bg-transparent border-0 border-b border-outline-variant py-3 text-body-lg" placeholder="<?php echo esc_attr__( 'Mehmet Yılmaz', 'justice-distinction' ); ?>" type="text">
                </div>
                <div class="space-y-2">
                    <label class="font-label-caps text-secondary text-[10px]"><?php esc_html_e( 'E-POSTA ADRESİ', 'justice-distinction' ); ?></label>
                    <input class="w-full bg-transparent border-0 border-b border-outline-variant py-3 text-body-lg" placeholder="<?php echo esc_attr__( 'mehmet@ornek.com', 'justice-distinction' ); ?>" type="email">
                </div>
                <div class="space-y-2">
                    <label class="font-label-caps text-secondary text-[10px]"><?php esc_html_e( 'TELEFON NUMARASI', 'justice-distinction' ); ?></label>
                    <input class="w-full bg-transparent border-0 border-b border-outline-variant py-3 text-body-lg" placeholder="<?php echo esc_attr__( '+90 5XX XXX XX XX', 'justice-distinction' ); ?>" type="tel">
                </div>
                <div class="space-y-2">
                    <label class="font-label-caps text-secondary text-[10px]"><?php esc_html_e( 'DANIŞMANLIK TÜRÜ', 'justice-distinction' ); ?></label>
                    <select class="w-full bg-transparent border-0 border-b border-outline-variant py-3 text-body-lg">
                        <option><?php esc_html_e( 'Ofiste Yüz Yüze Görüşme', 'justice-distinction' ); ?></option>
                        <option><?php esc_html_e( 'Online Video Konferans', 'justice-distinction' ); ?></option>
                        <option><?php esc_html_e( 'Telefon İle Danışmanlık', 'justice-distinction' ); ?></option>
                    </select>
                </div>
                <div class="col-span-full space-y-2">
                    <label class="font-label-caps text-secondary text-[10px]"><?php esc_html_e( 'KONU ÖZETİ (OPSİYONEL)', 'justice-distinction' ); ?></label>
                    <textarea class="w-full bg-transparent border-0 border-b border-outline-variant py-3 text-body-lg min-h-[100px]" placeholder="<?php echo esc_attr__( 'Lütfen kısaca danışmak istediğiniz konuyu özetleyin...', 'justice-distinction' ); ?>"></textarea>
                </div>
            </div>
            <div class="mt-12 flex justify-between border-t border-outline-variant pt-8">
                <button class="font-label-caps text-on-surface-variant flex items-center hover:text-primary transition-colors" onclick="nextStep(2)">
                    <span class="material-symbols-outlined mr-2">arrow_back</span> <?php esc_html_e( 'GERİ', 'justice-distinction' ); ?>
                </button>
                <button class="bg-primary text-on-primary px-10 py-3 font-label-caps hover:bg-secondary transition-all" onclick="nextStep(4)"><?php esc_html_e( 'RANDEVUYU TAMAMLA', 'justice-distinction' ); ?></button>
            </div>
        </div>

        <!-- Step 4: Success / Confirmation -->
        <div class="step-transition hidden text-center py-12" id="step-4">
            <div class="w-24 h-24 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-8">
                <span class="material-symbols-outlined text-secondary text-5xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </div>
            <h2 class="font-display-lg-mobile text-display-lg-mobile text-primary mb-4"><?php esc_html_e( 'Randevunuz Oluşturuldu', 'justice-distinction' ); ?></h2>
            <p class="text-body-lg text-on-surface-variant max-w-lg mx-auto mb-10"><?php esc_html_e( 'Talebiniz başarıyla alındı. Randevu detayları ve onay bilgisi e-posta adresinize gönderilmiştir.', 'justice-distinction' ); ?></p>
            <div class="bg-surface-container p-6 rounded-lg max-w-md mx-auto mb-10 text-left">
                <div class="flex justify-between mb-3">
                    <span class="font-label-caps text-on-surface-variant"><?php esc_html_e( 'TARİH:', 'justice-distinction' ); ?></span>
                    <span class="font-bold"><?php esc_html_e( '12 Ekim 2024, Pazartesi', 'justice-distinction' ); ?></span>
                </div>
                <div class="flex justify-between mb-3">
                    <span class="font-label-caps text-on-surface-variant"><?php esc_html_e( 'SAAT:', 'justice-distinction' ); ?></span>
                    <span class="font-bold">14:30</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-label-caps text-on-surface-variant"><?php esc_html_e( 'TÜR:', 'justice-distinction' ); ?></span>
                    <span class="font-bold"><?php esc_html_e( 'Online Video Konferans', 'justice-distinction' ); ?></span>
                </div>
            </div>
            <div class="flex flex-col md:flex-row justify-center gap-4">
                <button class="border border-primary text-primary px-8 py-3 font-label-caps hover:bg-primary hover:text-on-primary transition-all"><?php esc_html_e( 'TAKVİME EKLE', 'justice-distinction' ); ?></button>
                <a class="bg-primary text-on-primary px-8 py-3 font-label-caps hover:bg-secondary transition-all" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'ANASAYFAYA DÖN', 'justice-distinction' ); ?></a>
            </div>
        </div>
    </div>

    <!-- Trust Badges -->
    <div class="max-w-5xl mx-auto mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 text-center border-t border-outline-variant pt-16">
        <div class="flex flex-col items-center">
            <span class="material-symbols-outlined text-secondary text-3xl mb-4">lock</span>
            <h4 class="font-label-caps text-primary mb-2"><?php esc_html_e( 'GÜVENLİ VERİ', 'justice-distinction' ); ?></h4>
            <p class="text-on-surface-variant text-sm"><?php esc_html_e( 'Tüm bilgileriniz 256-bit SSL sertifikası ile uçtan uca korunmaktadır.', 'justice-distinction' ); ?></p>
        </div>
        <div class="flex flex-col items-center">
            <span class="material-symbols-outlined text-secondary text-3xl mb-4">privacy_tip</span>
            <h4 class="font-label-caps text-primary mb-2"><?php esc_html_e( 'KVKK UYUMLU', 'justice-distinction' ); ?></h4>
            <p class="text-on-surface-variant text-sm"><?php esc_html_e( 'Kişisel verileriniz KVKK kapsamında gizlilik prensibiyle işlenir.', 'justice-distinction' ); ?></p>
        </div>
        <div class="flex flex-col items-center">
            <span class="material-symbols-outlined text-secondary text-3xl mb-4">verified</span>
            <h4 class="font-label-caps text-primary mb-2"><?php esc_html_e( 'UZMAN GÖRÜŞÜ', 'justice-distinction' ); ?></h4>
            <p class="text-on-surface-variant text-sm"><?php esc_html_e( 'Alanında tecrübeli avukatlar ile doğrudan iletişim kurarsınız.', 'justice-distinction' ); ?></p>
        </div>
    </div>
</main>

<script>
function nextStep(step) {
    document.querySelectorAll('.step-transition').forEach(el => {
        el.classList.add('hidden');
    });
    const currentStep = document.getElementById('step-' + step);
    currentStep.classList.remove('hidden');
    for(let i = 1; i <= 4; i++) {
        const circle = document.getElementById('step-' + i + '-circle');
        if(i < step) {
            circle.className = 'w-10 h-10 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-bold mb-2 transition-colors';
            circle.innerHTML = '<span class="material-symbols-outlined text-sm">check</span>';
        } else if(i === step) {
            circle.className = 'w-10 h-10 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-bold mb-2 transition-colors';
            circle.innerText = i;
        } else {
            circle.className = 'w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold mb-2 transition-colors';
            circle.innerText = i;
        }
    }
    window.scrollTo({
        top: document.querySelector('.max-w-4xl').offsetTop - 100,
        behavior: 'smooth'
    });
}
function selectSlot(btn) {
    if(btn.classList.contains('cursor-not-allowed')) return;
    document.querySelectorAll('.time-slot').forEach(el => {
        el.classList.remove('bg-secondary', 'text-on-secondary', 'border-secondary');
    });
    btn.classList.add('bg-secondary', 'text-on-secondary', 'border-secondary');
}
</script>

<?php get_footer(); ?>
