<?php
/**
 * Template Name: Practice Area Page
 *
 * @package Justice_Distinction
 */

$slug = get_query_var( 'practice_area' );

$areas = [
    'divorce' => [
        'title'       => 'Boşanma ve Nafaka Davaları',
        'subtitle'    => 'Aile Hukuku',
        'icon'        => 'heart_broken',
        'description' => 'Boşanma, velayet, nafaka ve mal paylaşımı süreçlerinde uzman hukuki destek.',
        'content'     => [
            'Boşanma davaları, çiftlerin evlilik birliğinin sona ermesiyle ortaya çıkan hukuki sürecin tamamını kapsar. Müvekkillerimize boşanma davasının her aşamasında profesyonel hukuki danışmanlık ve dava takibi hizmeti sunuyoruz.',
            'Nafaka davaları; yoksulluk nafakası, iştirak nafakası ve tedbir nafakası olmak üzere üç ana başlıkta yürütülmektedir. Müvekkilimizin menfaatlerini en iyi şekilde koruyarak, adil bir nafaka kararı alınmasını sağlıyoruz.',
            'Velayet davalarında, çocuğun üstün yararı prensibi doğrultusunda hareket ediyor, anne veya babanın velayet hakkının korunması için gerekli tüm hukuki adımları atıyoruz. Mal rejimi tasfiyesi kapsamında edinilmiş mallara katılma rejimi, katkı payı ve değer artış payı alacakları ile ilgili davaları yürütüyoruz.',
        ],
        'keywords'    => 'Kayseri boşanma avukatı, nafaka davası, velayet davası, mal paylaşımı, aile hukuku avukatı',
        'faq'         => [
            [ 'Boşanma davası ne kadar sürer?', 'Çekişmeli boşanma davaları genellikle 1-3 yıl arasında sürmektedir. Anlaşmalı boşanma davaları ise 3-6 ay içerisinde sonuçlanabilir.' ],
            [ 'Nafaka miktarı nasıl belirlenir?', 'Nafaka miktarı; tarafların mali durumu, kusur oranı, müşterek çocukların ihtiyaçları ve tarafların yaşam standartları dikkate alınarak hakim tarafından takdir edilir.' ],
            [ 'Velayet davasında çocuğun görüşü alınır mı?', 'Çocuğun yaşına ve olgunluk düzeyine bağlı olarak, hakim çocuğun görüşünü pedagoji uzmanı eşliğinde alabilir. Genellikle 12 yaş ve üzeri çocukların görüşü dikkate alınır.' ],
        ],
    ],
    'criminal' => [
        'title'       => 'Ceza ve Dolandırıcılık Davaları',
        'subtitle'    => 'Ceza Hukuku',
        'icon'        => 'gavel',
        'description' => 'Ceza davalarında savunma ve müdafilik, dolandırıcılık ve bilişim suçları.',
        'content'     => [
            'Ceza hukuku alanında; soruşturma evresinden kovuşturma evresine kadar müvekkillerimize kapsamlı hukuki destek sağlıyoruz. Şüpheli, sanık, mağdur veya müşteki sıfatıyla yürütülen tüm ceza yargılamalarında profesyonel temsil hizmeti sunuyoruz.',
            'Dolandırıcılık suçları, nitelikli dolandırıcılık, bilişim sistemleri aracılığıyla dolandırıcılık ve çevrimiçi dolandırıcılık vakalarında uzmanlaşmış ekibimizle müvekkillerimizin mağduriyetlerinin giderilmesi ve haklarının korunması için çalışıyoruz.',
            'Kasten yaralama, tehdit, hakaret, yağma, hırsızlık, uyuşturucu madde suçları ve malvarlığına karşı suçlar başta olmak üzere Türk Ceza Kanunu kapsamındaki tüm suç tiplerinde savunma ve müdafilik hizmeti veriyoruz.',
        ],
        'keywords'    => 'Kayseri ceza avukatı, dolandırıcılık avukatı, bilişim suçları, ceza savunma, soruşturma avukatı',
        'faq'         => [
            [ 'Gözaltına alındığımda ne yapmalıyım?', 'En kısa sürede bir avukata ulaşmalı ve ifade vermeden önce avukatınızla görüşme hakkınızı kullanmalısınız. Susma hakkınız olduğunu unutmayın.' ],
            [ 'Dolandırıcılık suçunun cezası nedir?', 'Temel dolandırıcılık suçu 1-5 yıl arası hapis cezası gerektirir. Nitelikli dolandırıcılık hallerinde ceza 3-10 yıla kadar çıkabilmektedir.' ],
            [ 'Ceza davasında şikayetten vazgeçebilir miyim?', 'Şikayete tabi suçlarda, soruşturma veya kovuşturma aşamasında şikayetten vazgeçebilirsiniz. Ancak şikayete tabi olmayan suçlarda kamu davası devam eder.' ],
        ],
    ],
    'inheritance' => [
        'title'       => 'Miras ve İzale-i Şuyu Davaları',
        'subtitle'    => 'Miras Hukuku',
        'icon'        => 'account_balance',
        'description' => 'Miras paylaşımı, tenkis davası, izale-i şuyu ile ortaklığın giderilmesi.',
        'content'     => [
            'Miras hukuku, bir kişinin ölümü halinde malvarlığının mirasçılarına intikalini düzenleyen hukuk dalıdır. Müvekkillerimize mirasın açılmasından paylaşımına kadar geçen süreçte kapsamlı hukuki danışmanlık ve dava takibi hizmeti sunuyoruz.',
            'İzale-i şuyu (ortaklığın giderilmesi) davası, mirasçılar arasında paylı mülkiyete konu taşınmazların satış yoluyla ortaklığının sona erdirilmesini sağlayan hukuki yoldur. Kayseri genelinde izale-i şuyu davalarında uzman ekibimizle hizmet vermekteyiz.',
            'Tenkis davası, saklı paylı mirasçıların, miras bırakanın tasarruf oranını aşan tasarruflarının iptalini talep ettiği davalardır. Muris muvazaası, veraset ilamı ve mirasın reddi konularında da hukuki destek sağlıyoruz.',
        ],
        'keywords'    => 'Kayseri miras avukatı, izale-i şuyu davası, tenkis davası, ortaklığın giderilmesi, muris muvazaası',
        'faq'         => [
            [ 'İzale-i şuyu davası nedir?', 'Paylı mülkiyete konu bir malın, paydaşlar arasında satış yoluyla ortaklığının giderilmesi için açılan davadır. Mahkeme taşınmazın açık artırma ile satışına karar verir.' ],
            [ 'Miras kime kalır?', 'Yasal mirasçılar; altsoy (çocuklar, torunlar), eş, anne-baba ve kardeşlerdir. Altsoy varsa miras öncelikle onlara kalır. Eş, mirasçılarla birlikte belirli oranlarda mirasa hak kazanır.' ],
            [ 'Miras reddi nasıl yapılır?', 'Mirası reddetmek için miras bırakanın ölüm tarihinden itibaren 3 ay içinde sulh hukuk mahkemesine başvurarak mirası reddetme beyanında bulunmanız gerekir.' ],
        ],
    ],
    'rental' => [
        'title'       => 'Kira ve Sözleşme Hukuku',
        'subtitle'    => 'Borçlar Hukuku',
        'icon'        => 'description',
        'description' => 'Kira uyuşmazlıkları, tahliye davası, kira tespiti ve sözleşme danışmanlığı.',
        'content'     => [
            'Kira hukuku alanında; konut ve çatılı işyeri kiralarına ilişkin uyuşmazlıklarda kiracı ve mal sahibi müvekkillerimize hukuki danışmanlık ve dava takibi hizmeti sunuyoruz. Kira tespit davaları, kira uyarlama talepleri ve tahliye davaları başlıca çalışma alanlarımızdır.',
            'Tahliye taahhüdü, ihtarlı tahliye ve temerrüt nedeniyle tahliye süreçlerinde müvekkillerimizin haklarını koruyor, yasal sürecin doğru ve eksiksiz işlemesini sağlıyoruz. Kira bedelinin güncellenmesi ve uyarlanması konularında da danışmanlık hizmeti vermekteyiz.',
            'Sözleşmeler hukuku kapsamında; alım-satım, kira, eser, vekalet ve ticari sözleşmelerin hazırlanması, incelenmesi ve uyuşmazlık halinde dava takibi hizmetleri sunuyoruz.',
        ],
        'keywords'    => 'Kayseri kira avukatı, tahliye davası, kira uyuşmazlığı, sözleşme danışmanlığı, kira tespit davası',
        'faq'         => [
            [ 'Kiracı nasıl tahliye edilir?', 'Kiracının tahliyesi için; kira süresinin sona ermesi, ihtarnameye rağmen ödememe, tahliye taahhüdü veya ihtiyaç nedeniyle dava açılması gibi yasal yollar mevcuttur.' ],
            [ 'Kira artış oranı nasıl belirlenir?', 'Konut kiralarında kira artış oranı TÜİK tarafından açıklanan 12 aylık ortalama TÜFE oranını geçemez. İşyeri kiralarında taraflar serbestçe artış oranı kararlaştırabilir.' ],
            [ 'Sözleşme feshi halinde tazminat ödenir mi?', 'Haksız fesih halinde karşı tarafın uğradığı zararın tazmini gerekebilir. Sözleşmede cezai şart kararlaştırılmışsa bu tutar da talep edilebilir.' ],
        ],
    ],
    'labor' => [
        'title'       => 'İşçi Alacak Davaları',
        'subtitle'    => 'İş Hukuku',
        'icon'        => 'badge',
        'description' => 'Kıdem tazminatı, ihbar tazminatı, işe iade davası, işçi alacakları.',
        'content'     => [
            'İş hukuku alanında işçi ve işveren müvekkillerimize kapsamlı hukuki hizmet sunuyoruz. Kıdem tazminatı, ihbar tazminatı, yıllık izin ücreti, fazla mesai alacağı, hafta tatili ve genel tatil ücreti gibi işçilik alacaklarının tahsili için dava takibi yapıyoruz.',
            'İşe iade davaları, iş sözleşmesinin geçerli bir sebep olmaksızın feshedilmesi halinde işçinin işine geri dönebilmesi için başvurulan hukuki yoldur. Kayseri genelinde işe iade davalarında uzman ekibimizle hizmet vermekteyiz.',
            'İş kazası ve meslek hastalığından kaynaklanan tazminat davaları, hizmet tespit davaları ve işçi ile işveren arasındaki diğer uyuşmazlıklarda da hukuki danışmanlık sağlıyoruz.',
        ],
        'keywords'    => 'Kayseri işçi alacak avukatı, kıdem tazminatı, işe iade davası, fazla mesai, işçi hakları',
        'faq'         => [
            [ 'Kıdem tazminatına nasıl hak kazanılır?', 'Aynı işyerinde en az 1 yıl çalışmış olmak ve iş sözleşmesinin belirli şartlarla sona ermesi gerekir. İşçinin istifa etmesi halinde kıdem tazminatı alamaz.' ],
            [ 'İhbar tazminatı nedir?', 'İş sözleşmesinin ihbar süresine uyulmadan feshedilmesi halinde ödenen tazminattır. İhbar süresi kıdeme göre 2-8 hafta arasında değişir.' ],
            [ 'Fazla mesai ücreti nasıl hesaplanır?', 'Haftalık 45 saati aşan çalışmalar fazla mesai sayılır. Her bir saat fazla mesai için normal saatlik ücretin %50 fazlası ödenir.' ],
        ],
    ],
    'debt' => [
        'title'       => 'İcra, Borç ve İflas Hukuku',
        'subtitle'    => 'İcra ve İflas Hukuku',
        'icon'        => 'receipt_long',
        'description' => 'İcra takibi, borç yapılandırma, konkordato, iflas ve yeniden yapılandırma.',
        'content'     => [
            'İcra hukuku alanında; ilamsız icra takibi, ilamlı icra takibi, kambiyo senetlerine mahsus icra takibi ve rehnin paraya çevrilmesi yoluyla takip işlemlerini yürütüyor, alacaklı veya borçlu müvekkillerimizin haklarını koruyoruz.',
            'Borç yapılandırma ve konkordato süreçlerinde borçlu şirketlerin ve bireylerin borçlarını yeniden yapılandırarak mali durumlarını düzeltmelerine yardımcı oluyoruz. İcra takiplerinin durdurulması ve borçların yeniden yapılandırılması konularında danışmanlık hizmeti sunuyoruz.',
            'İflas hukuku kapsamında; iflas takibi, iflasın ertelenmesi, iflasın kaldırılması ve iflas masası işlemlerinde hukuki destek sağlıyoruz. Kayseri genelinde icra ve iflas hukuku alanında uzman ekibimizle hizmetinizdeyiz.',
        ],
        'keywords'    => 'Kayseri icra avukatı, borç yapılandırma, konkordato, icra takibi, iflas hukuku',
        'faq'         => [
            [ 'İcra takibi nasıl başlatılır?', 'Alacaklı, borçlu aleyhine icra dairesine başvurarak ödeme emri gönderilmesini talep eder. Borçlu 7 gün içinde borcu ödemez veya itiraz etmezse takip kesinleşir.' ],
            [ 'Borç yapılandırma nedir?', 'Borçlunun borçlarını yeniden yapılandırarak taksitlendirmesi veya konkordato yoluyla borçlarından kurtulması sürecidir. Mahkeme onayı ile borçlar yeniden yapılandırılabilir.' ],
            [ 'İcra takibine itiraz nasıl yapılır?', 'Ödeme emrinin tebliğinden itibaren 7 gün içinde icra dairesine yazılı itiraz dilekçesi verilir. İtiraz takibi durdurur ve alacaklı itirazın iptali davası açabilir.' ],
        ],
    ],
    'compensation' => [
        'title'       => 'Tazminat Davaları',
        'subtitle'    => 'Tazminat Hukuku',
        'icon'        => 'balance',
        'description' => 'Maddi ve manevi tazminat, trafik kazası tazminatı, iş kazası tazminatı.',
        'content'     => [
            'Tazminat hukuku, bir kişinin hukuka aykırı bir eylem veya ihmal sonucu uğradığı zararın giderilmesini amaçlayan hukuk dalıdır. Maddi tazminat ve manevi tazminat olmak üzere iki ana başlıkta müvekkillerimize hizmet sunuyoruz.',
            'Trafik kazası tazminat davaları, ölümlü veya yaralanmalı trafik kazalarında mağdurların uğradığı maddi ve manevi zararların tazmini için açılan davalardır. Değer kaybı, tedavi giderleri ve bakıcı giderleri gibi kalemlerin tahsilini sağlıyoruz.',
            'İş kazası tazminat davaları, işçinin iş kazası veya meslek hastalığı sonucu uğradığı zararların işverenden tahsili için açılan davalardır. Manevi tazminat talepleri ve destekten yoksun kalma tazminatı konularında da hukuki destek veriyoruz.',
        ],
        'keywords'    => 'Kayseri tazminat avukatı, trafik kazası tazminatı, manevi tazminat, maddi tazminat, iş kazası tazminatı',
        'faq'         => [
            [ 'Maddi tazminat nasıl hesaplanır?', 'Maddi zarar; fiili zarar, yoksun kalınan kar ve bozulan ekonomik denge kriterlerine göre hesaplanır. Trafik kazalarında aktüerya raporu ile somut zarar belirlenir.' ],
            [ 'Manevi tazminat miktarı nasıl belirlenir?', 'Olayın ağırlığı, tarafların kusur oranı, sosyal ve ekonomik durumları ile hakkaniyet ilkesi dikkate alınarak hakim tarafından takdir edilir.' ],
            [ 'Tazminat davası ne kadar sürer?', 'Davanın karmaşıklığına bağlı olarak 1-3 yıl arasında sürebilir. Basit trafik kazası davaları daha kısa sürede sonuçlanabilir.' ],
        ],
    ],
    'constitutional' => [
        'title'       => 'AYM ve AİHM Başvuru',
        'subtitle'    => 'Anayasa ve İnsan Hakları Hukuku',
        'icon'        => 'scale',
        'description' => 'Anayasa Mahkemesi bireysel başvuru, AİHM başvurusu, insan hakları ihlalleri.',
        'content'     => [
            'Anayasa Mahkemesi\'ne bireysel başvuru, temel hak ve özgürlükleri kamu gücü tarafından ihlal edilen kişilerin başvurabileceği önemli bir hukuki yoldur. Adil yargılanma hakkı, yaşam hakkı, işkence yasağı, özel hayata saygı hakkı başta olmak üzere AYM\'nin görev alanına giren tüm hak ihlallerinde başvuru sürecini yürütüyoruz.',
            'Avrupa İnsan Hakları Mahkemesi (AİHM), Avrupa İnsan Hakları Sözleşmesi\'nde güvence altına alınan hakların ihlali durumunda iç hukuk yollarının tüketilmesinin ardından başvurulabilecek uluslararası bir yargı merciidir. Strazburg merkezli mahkemeye yapılacak başvurularda müvekkillerimize hukuki danışmanlık sağlıyoruz.',
            'Adil yargılanma hakkı, makul sürede yargılanma hakkı, ifade özgürlüğü, toplantı ve gösteri yürüyüşü düzenleme hakkı, mülkiyet hakkı ve ayrımcılık yasağı gibi temel hak ihlallerinde başvuru sürecinin her aşamasında müvekkillerimizin yanındayız.',
        ],
        'keywords'    => 'Kayseri AYM başvuru avukatı, AİHM başvurusu, bireysel başvuru, insan hakları ihlali, Strazburg avukatı',
        'faq'         => [
            [ 'AYM\'ye bireysel başvuru nasıl yapılır?', 'Tüm iç hukuk yolları tükendikten sonra, nihai kararın tebliğinden itibaren 30 gün içinde Anayasa Mahkemesi\'ne bireysel başvuruda bulunulabilir.' ],
            [ 'AİHM başvurusu için iç hukuk yolları tüketilmeli mi?', 'Evet, AİHM\'e başvurmadan önce Türkiye\'deki tüm yargısal başvuru yollarının tüketilmiş olması gerekir. Aksi halde başvuru kabul edilemez.' ],
            [ 'AYM başvurusu ne kadar sürer?', 'Anayasa Mahkemesi bireysel başvuruları ortalama 2-3 yıl içerisinde sonuçlandırılmaktadır. Ancak bazı dosyalar daha kısa veya daha uzun sürebilir.' ],
        ],
    ],
    'litigation' => [
        'title'       => 'Dava Takibi',
        'subtitle'    => 'Genel Dava ve Uyuşmazlık Çözümü',
        'icon'        => 'folder',
        'description' => 'Hukuki uyuşmazlıkların çözümü, dava takibi, arabuluculuk ve alternatif çözüm.',
        'content'     => [
            'Dava takibi hizmetimiz kapsamında; hukuk davaları, ceza davaları, idari davalar ve ticari davalar olmak üzere her türlü yargısal süreçte müvekkillerimizi temsil ediyoruz. Dava stratejisinin belirlenmesinden kararın icrasına kadar geçen tüm aşamalarda profesyonel hukuki destek sağlıyoruz.',
            'Arabuluculuk, dava şartı olarak veya ihtiyari olarak uyuşmazlıkların mahkeme dışında çözülmesini sağlayan alternatif uyuşmazlık çözüm yöntemidir. İş hukuku, ticari uyuşmazlıklar ve tüketici uyuşmazlıklarında arabuluculuk sürecinde müvekkillerimize danışmanlık ve temsil hizmeti sunuyoruz.',
            'Kayseri genelinde bireysel ve kurumsal müvekkillerimize her türlü hukuki uyuşmazlıkta dava takibi ve hukuki danışmanlık hizmeti vermekteyiz. Hukuki sorunlarınız için bizimle iletişime geçebilir, uzman ekibimizden randevu alabilirsiniz.',
        ],
        'keywords'    => 'Kayseri avukat, dava takibi, hukuki danışmanlık, arabuluculuk, hukuk bürosu',
        'faq'         => [
            [ 'Dava açmadan önce arabuluculuk zorunlu mu?', 'İş hukuku, ticari uyuşmazlıklar ve tüketici uyuşmazlıklarında dava açmadan önce arabuluculuğa başvurmak zorunludur. Arabuluculukta anlaşma sağlanamazsa dava açılabilir.' ],
            [ 'Dava masrafları ne kadar?', 'Dava masrafları; harçlar, bilirkişi ücretleri, tanık giderleri ve vekalet ücretinden oluşur. Mahkeme sonunda haksız çıkan taraf masrafları öder.' ],
            [ 'Dava kaç duruşmada biter?', 'Davanın niteliğine göre değişmekle birlikte, ortalama bir hukuk davası 3-5 duruşmada sonuçlanabilir. Ancak bilirkişi incelemesi gereken davalar daha uzun sürebilir.' ],
        ],
    ],
];

$area = isset( $areas[ $slug ] ) ? $areas[ $slug ] : null;

get_header();

if ( ! $area ) : ?>
    <main class="min-h-screen flex items-center justify-center px-margin-mobile">
        <div class="text-center">
            <h1 class="font-display-lg text-4xl text-primary mb-4"><?php esc_html_e( 'Sayfa Bulunamadı', 'justice-distinction' ); ?></h1>
            <p class="font-body-lg text-on-surface-variant mb-8"><?php esc_html_e( 'Aradığınız çalışma alanı bulunamadı.', 'justice-distinction' ); ?></p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block bg-primary text-white px-8 py-4 rounded-lg font-label-caps"><?php esc_html_e( 'ANASAYFAYA DÖN', 'justice-distinction' ); ?></a>
        </div>
    </main>
<?php else : ?>
    <main>
        <!-- Hero -->
        <section class="relative bg-primary-container text-on-primary-container py-24">
            <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
                <span class="font-label-caps text-secondary tracking-[0.2em] mb-4 block"><?php echo esc_html( $area['subtitle'] ); ?></span>
                <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg mb-6 max-w-3xl"><?php echo esc_html( $area['title'] ); ?></h1>
                <p class="font-body-lg max-w-2xl text-on-primary-container"><?php echo esc_html( $area['description'] ); ?></p>
            </div>
        </section>

        <!-- Content -->
        <section class="py-section-padding px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
                <div class="lg:col-span-2 space-y-8">
                    <?php foreach ( $area['content'] as $paragraph ) : ?>
                        <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed"><?php echo esc_html( $paragraph ); ?></p>
                    <?php endforeach; ?>
                    <div class="bg-surface-container-low p-8 rounded-lg border border-outline-variant mt-8">
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'Hemen Danışmanlık Alın', 'justice-distinction' ); ?></h3>
                        <p class="font-body-md text-on-surface-variant mb-6"><?php esc_html_e( 'Profesyonel hukuki destek için bizimle iletişime geçin.', 'justice-distinction' ); ?></p>
                        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="inline-block bg-primary text-white px-8 py-4 rounded-lg font-label-caps hover:bg-secondary transition-all"><?php esc_html_e( 'İletişime Geç', 'justice-distinction' ); ?></a>
                    </div>
                </div>
                <div class="lg:col-span-1">
                    <div class="bg-surface-container p-8 rounded-lg border border-outline-variant">
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'Çalışma Alanları', 'justice-distinction' ); ?></h3>
                        <ul class="space-y-3">
                            <?php foreach ( $areas as $s => $a ) : ?>
                                <li>
                                    <a class="flex items-center gap-3 font-body-md text-on-surface-variant hover:text-secondary transition-colors <?php echo $s === $slug ? 'text-secondary font-bold' : ''; ?>" href="<?php echo esc_url( home_url( '/practice/' . $s ) ); ?>">
                                        <span class="material-symbols-outlined text-sm">chevron_right</span>
                                        <?php echo esc_html( $a['title'] ); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section class="py-section-padding bg-surface-dim px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
            <h2 class="font-headline-md text-headline-md text-primary mb-12"><?php esc_html_e( 'Sıkça Sorulan Sorular', 'justice-distinction' ); ?></h2>
            <div class="max-w-3xl space-y-4">
                <?php foreach ( $area['faq'] as $faq ) : ?>
                    <div class="bg-surface p-6 rounded-lg border border-outline-variant">
                        <h3 class="font-bold text-primary mb-2"><?php echo esc_html( $faq[0] ); ?></h3>
                        <p class="font-body-md text-on-surface-variant leading-relaxed"><?php echo esc_html( $faq[1] ); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
<?php endif; ?>

<?php get_footer(); ?>
