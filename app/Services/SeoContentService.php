<?php

namespace App\Services;

class SeoContentService
{
    public const CANONICAL_BASE = 'https://www.proaslift.com';
    public const PHONE_DISPLAY = '0544 894 68 94';
    public const PHONE_TEL = '+905448946894';
    public const WHATSAPP_URL = 'https://wa.me/905448946894';
    public const APP_STORE_URL = 'https://apps.apple.com/tr/app/proaslift/id6759846797?l=tr';
    public const PLAY_STORE_URL = 'https://play.google.com/store/apps/details?id=com.harmansah.asansor&pcampaignid=web_share';
    public const OG_IMAGE_URL = 'https://www.proaslift.com/og/proaslift.png';
    public const LASTMOD = '2026-12-11';

    public function canonicalUrl(string $path = '/'): string
    {
        $normalized = '/' . ltrim($path, '/');

        return $normalized === '/'
            ? self::CANONICAL_BASE . '/'
            : rtrim(self::CANONICAL_BASE . $normalized, '/');
    }

    public function organizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => 'https://harmansahyazilim.com/#organization',
            'name' => 'Harmanşah Yazılım',
            'url' => 'https://harmansahyazilim.com',
            'telephone' => self::PHONE_TEL,
            'email' => 'info@harmansahyazilim.com',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Sarıköprü Mah. Ömer Halisdemir Küme Evler, Teknopark No:31 İç Kapı B33',
                'addressLocality' => 'Merkez',
                'addressRegion' => 'Niğde',
                'postalCode' => '51300',
                'addressCountry' => 'TR',
            ],
            'sameAs' => [
                'https://harmansahyazilim.com',
                'https://www.instagram.com/harmansahyazilim/',
                'https://www.linkedin.com/company/harman%C5%9Fah-yaz%C4%B1l%C4%B1m/',
                'https://voice.harmansahyazilim.com',
            ],
        ];
    }

    public function websiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => self::CANONICAL_BASE . '/#website',
            'name' => 'ProAsLift',
            'url' => self::CANONICAL_BASE . '/',
            'inLanguage' => 'tr-TR',
            'publisher' => [
                '@id' => 'https://harmansahyazilim.com/#organization',
            ],
        ];
    }

    public function softwareApplicationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            '@id' => self::CANONICAL_BASE . '/#software',
            'name' => 'ProAsLift',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web, iOS, Android',
            'url' => self::CANONICAL_BASE . '/',
            'description' => 'ProAsLift, asansör bakım ve servis firmaları için geliştirilmiş bulut tabanlı operasyon yönetim yazılımıdır. Periyodik bakım, arıza, QR ve etiket takibi, teklif onayı, rota planlama, depo ve cari süreçlerini web ve mobilde birleştirir.',
            'featureList' => [
                'Periyodik Bakım Takibi ve Aylık Toplu Bakım Planlama',
                'Fotoğraflı Arıza Bildirimi ve Teknisyen Atama',
                'Bina/Asansör Kayıtları, Mobil QR Okutma ve Muayene Etiketi Takibi',
                'Dijital Durum Tespit Raporu (DTR) ve Kurtarma Formu',
                'Link Üzerinden Müşteri Teklif Onayı ve PDF Teklif',
                'Cari Hesap, Alacak-Borç, Çek-Senet ve Gelir-Gider Takibi',
                'Akıllı Rota Planlayıcı (GPS ve Depo Başlangıçlı)',
                'Depo ve Yedek Parça Stok Yönetimi',
                'Bina Yöneticisi Müşteri Portalı ve SMS Onay Bildirimleri',
            ],
            'downloadUrl' => [
                self::APP_STORE_URL,
                self::PLAY_STORE_URL,
            ],
            'installUrl' => [
                self::APP_STORE_URL,
                self::PLAY_STORE_URL,
            ],
            'publisher' => $this->organizationSchema(),
            // TODO: Fiyat bilgisi kamuya açıldığında 'offers' alanı eklenecek.
        ];
    }

    public function faqSchema(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(static fn (array $item): array => [
                '@type' => 'Question',
                'name' => $item['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $item['answer'],
                ],
            ], $items),
        ];
    }

    public function breadcrumbSchema(array $crumbs): array
    {
        $list = [];
        foreach (array_values($crumbs) as $index => $crumb) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['name'],
                'item' => $this->canonicalUrl($crumb['path']),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    public function homepageFaqs(): array
    {
        return [
            [
                'question' => 'Mevcut Excel verilerimizi sisteme aktarabilir miyiz?',
                'answer' => 'Evet, binalarınızı ve müşteri listelerinizi toplu olarak sisteme aktarmanıza yardımcı oluyoruz.',
            ],
            [
                'question' => 'Kurulum ve geçiş süreci ne kadar sürer?',
                'answer' => 'Sistem bulut tabanlı olduğu için ekstra sunucu kurulumu gerektirmez; birkaç saat içinde kullanmaya başlayabilirsiniz.',
            ],
            [
                'question' => 'Teknisyenlerin uygulamayı öğrenmesi zor mu?',
                'answer' => 'Mobil arayüz son derece sade ve anlaşılır tasarlandığı için teknisyenler ekstra eğitime ihtiyaç duymadan hemen kullanmaya başlayabilir.',
            ],
            [
                'question' => 'Verilerimiz güvende mi?',
                'answer' => 'Tüm verileriniz şifrelenmiş sunucularda saklanır ve KVKK standartlarına uygun şekilde işlenir.',
            ],
        ];
    }

    public function modules(): array
    {
        return [
            'bakim-takibi' => [
                'slug' => 'bakim-takibi',
                'short_title' => 'Bakım Takibi',
                'h1' => 'Asansör Bakım Takip Programı',
                'meta_title' => 'Asansör Bakım Takip Programı | ProAsLift',
                'meta_description' => 'Aylık periyodik bakım planlama, toplu bakım sihirbazı, teknisyen kontrol listesi ve yönetici onay linki ile asansör bakım süreçlerini dijitalleştirin.',
                'eyebrow' => 'Modül • Periyodik Bakım Yönetimi',
                'lead' => 'Aylık bakım planlarını dakikalar içinde oluşturun, teknisyenlerinize atayın ve sahada doldurulan bakım raporlarını anlık olarak ofisten takip edin.',
                'lastmod' => self::LASTMOD,
                'mockup_title' => 'Aylık Bakım Takip Paneli',
                'mockup_cards' => [
                    ['title' => 'Toplu Bakım Sihirbazı', 'desc' => 'Tüm binalar için aylık bakım planını tek ekranda önizleyin ve oluşturun.'],
                    ['title' => 'Kontrol Listesi & Rapor', 'desc' => 'Firmaya özel bakım maddeleri, teknisyen notları ve PDF bakım raporu.'],
                    ['title' => 'Yönetici Onay Bağlantısı', 'desc' => 'Bina yöneticisine SMS ile giden tek tıkla dijital bakım onay linki.'],
                    ['title' => 'Anlık Durum Takibi', 'desc' => 'Planlandı, devam ediyor ve tamamlandı durumlarını canlı izleyin.'],
                ],
                'problem' => [
                    'Asansör bakım firmalarının en sık yaşadığı operasyonel tıkanıklık, her ay tekrarlanan periyodik bakımların Excel tabloları, duvar takvimleri veya WhatsApp grupları üzerinden takip edilmeye çalışılmasıdır. Bina sayısı arttıkça hangi binaya bu ay gidildiği, hangi teknisyenin hangi asansörde ne işlem yaptığı ve bakım formunun bina yöneticisi tarafından onaylanıp onaylanmadığı kolayca gözden kaçabilir.',
                    'Kağıt bakım formları sahada kaybolabilir, ofise geç ulaşabilir ya da okunaksız yazılar nedeniyle geriye dönük incelemelerde sorun çıkarabilir. Ayrıca her ay onlarca veya yüzlerce bina için tek tek bakım kaydı açmak ofis ekibine ciddi bir zaman maliyeti yükler.',
                ],
                'solution' => [
                    'ProAsLift Bakım Takibi modülü, periyodik bakım döngüsünün tamamını bulut tabanlı tek bir iş akışına taşır. Aylık Toplu Bakım Sihirbazı sayesinde seçtiğiniz binalar için o ayın tüm bakım kayıtlarını önizleyerek toplu şekilde oluşturabilir ve ilgili teknisyenlere atayabilirsiniz.',
                    'Firmaya özel bakım kontrol listesi ayarlarından kendi standart kontrol maddelerinizi tanımlayabilirsiniz. Bakım tamamlandığında sistem düzenli bir bakım raporu üretir, PDF olarak indirilebilir hale getirir ve isteğe bağlı olarak bina yöneticisine SMS üzerinden güvenli bakım onay bağlantısı gönderir.',
                ],
                'steps' => [
                    ['title' => '1. Binaları ve Kontrol Maddelerini Hazırlayın', 'body' => 'Bina ve asansör kayıtlarınızı tanımlayın. Ayarlar bölümünden firmanızın saha standartlarına uygun bakım kontrol listesi maddelerini belirleyin.'],
                    ['title' => '2. Aylık Toplu Bakım Planını Oluşturun', 'body' => 'Aylık Toplu Bakım Sihirbazı ile bakım yapılacak binaları ve tarih aralığını seçin; oluşturmadan önce önizleme ekranında kontrol edin ve tek tıkla planlayın.'],
                    ['title' => '3. Teknisyenlere Atayın ve Sahada İşleyin', 'body' => 'Atanan bakımlar teknisyenin web ve mobil ekranına anında düşer. Teknisyen işe başlar, kontrol listesini işaretler ve detaylı bakım raporunu doldurur.'],
                    ['title' => '4. PDF Rapor ve Yönetici Onayı Alın', 'body' => 'Tamamlanan bakımın raporu ofis panelinde anında görünür. Bina yöneticisine SMS ile gönderilen onay bağlantısı üzerinden dijital onay toplanır ve arşivlenir.'],
                ],
                'mobile' => [
                    'ProAsLift iOS ve Android mobil uygulamasında teknisyenler yalnızca kendilerine atanan günlük ve aylık bakım listesini sade bir ekranda görür. Bir bakımı seçtiklerinde bina adresi, asansör bilgisi ve işe başlama butonu doğrudan karşılarına çıkar.',
                    'Teknisyen sahada kontrol maddelerini tek dokunuşla işaretler, varsa tespit ettiği eksikleri not düşer ve bakım raporunu kaydeder. Kaydedilen veriler ofis paneline anında yansır; böylece telefon trafiği ve akşam ofise kağıt form teslim etme zorunluluğu ortadan kalkar.',
                ],
                'faqs' => [
                    ['question' => 'Aylık bakımları her bina için tek tek mi açmam gerekiyor?', 'answer' => 'Hayır. Aylık Toplu Bakım Sihirbazı ile seçtiğiniz tüm binalar için dönemsel bakım kayıtlarını önizleyip tek seferde oluşturabilirsiniz.'],
                    ['question' => 'Bakım kontrol listesi maddelerini kendi firmamıza göre düzenleyebilir miyiz?', 'answer' => 'Evet. Yönetim panelindeki kontrol listesi ayarlarından firmanıza özel bakım maddeleri ekleyebilir veya mevcut listeyi düzenleyebilirsiniz.'],
                    ['question' => 'Bina yöneticisi bakım yapıldığını nasıl onaylar?', 'answer' => 'Bakım tamamlandığında bina yöneticisine SMS ile güvenli bir onay bağlantısı gönderilebilir. Yönetici uygulama indirmeden tarayıcı üzerinden bakımı onaylayabilir.'],
                    ['question' => 'Geçmiş bakım raporlarına sonradan PDF olarak ulaşabilir miyiz?', 'answer' => 'Evet. Tamamlanan tüm bakım kayıtları ve detaylı bakım raporları bina bazında arşivlenir ve istediğiniz zaman PDF olarak indirilebilir.'],
                ],
            ],

            'ariza-takibi' => [
                'slug' => 'ariza-takibi',
                'short_title' => 'Arıza Takibi',
                'h1' => 'Asansör Arıza Takip Programı',
                'meta_title' => 'Asansör Arıza Takip Programı | ProAsLift',
                'meta_description' => 'Fotoğraflı arıza kaydı, teknisyene anında atama, sahada müdahale takibi ve arızadan bakım oluşturma özellikleriyle asansör arıza süreçlerini hızlandırın.',
                'eyebrow' => 'Modül • Arıza & Acil Müdahale',
                'lead' => 'Bina yöneticisinden gelen arıza bildirimini saniyeler içinde kayıt altına alın, en uygun teknisyene atayın ve kapanışa kadar her aşamayı canlı takip edin.',
                'lastmod' => self::LASTMOD,
                'mockup_title' => 'Arıza Bildirimi ve Müdahale Akışı',
                'mockup_cards' => [
                    ['title' => 'Fotoğraflı Arıza Kaydı', 'desc' => 'Bina, arıza türü, öncelik ve saha fotoğraflarıyla eksiksiz kayıt.'],
                    ['title' => 'Tek Tıkla Teknisyen Atama', 'desc' => 'Arızayı müsait teknisyene atayın, mobil ekrana anında düşsün.'],
                    ['title' => 'İşe Başla & Tamamla', 'desc' => 'Teknisyen müdahale başlangıcını ve çözüm notunu sahadan işler.'],
                    ['title' => 'Arızadan Bakım Oluşturma', 'desc' => 'Gerekli durumlarda arıza kaydını doğrudan bakım iş emrine çevirin.'],
                ],
                'problem' => [
                    'Asansör arızaları acil müdahale gerektirir. Arıza ihbarları yalnızca telefon görüşmeleri veya mesajlaşma uygulamalarıyla yürütüldüğünde hangi arızanın kime iletildiği, teknisyenin binaya ulaşıp ulaşmadığı ve arızanın kalıcı olarak çözülüp çözülmediği kolayca karışabilir.',
                    'Aynı binada tekrar eden arızaların geçmişi tutulmadığında kronik parça sorunları fark edilemez. Bu durum hem müşteri memnuniyetini düşürür hem de saha ekibinin aynı adrese gereksiz yere tekrar gitmesine yol açar.',
                    'Ayrıca mesai saatleri içinde birden fazla binadan art arda arıza bildirimi geldiğinde hangi teknisyenin hangi bölgede müsait olduğunu ve hangi arızanın yüksek öncelikli olduğunu anlık görebilmek ofis yöneticisi için kritik bir ihtiyaçtır.',
                ],
                'solution' => [
                    'ProAsLift Arıza Takibi modülü, arıza bildiriminden kapanışa kadar tüm süreci kayıtlı ve izlenebilir hale getirir. Ofis ekibi gelen ihbarı bina ve arıza tipi bilgileriyle sisteme girer, dilerse fotoğraf ekler ve ilgili teknisyene atar.',
                    'Teknisyen sahada işe başladığını ve arızayı tamamladığını sistem üzerinden günceller. Arıza incelemesi sonucunda kapsamlı bir bakım veya parça değişimi gerekiyorsa, kayıt üzerinden doğrudan yeni bir bakım planı oluşturulabilir.',
                    'Arıza istatistikleri ekranında açık, işlemde ve tamamlanan kayıtlar tek bakışta izlenir. Bina bazlı arıza geçmişi sayesinde sık arıza veren asansörler kolayca tespit edilerek bina yöneticisine önleyici revizyon veya parça değişim teklifi sunulabilir.',
                ],
                'steps' => [
                    ['title' => '1. Arıza Bildirimini Oluşturun', 'body' => 'Bina, arıza açıklaması, arıza türü ve varsa görsellerle yeni arıza kaydını saniyeler içinde açın.'],
                    ['title' => '2. Teknisyene Atayın', 'body' => 'Arızayı ilgili saha personeline atayın. Atama bilgisi teknisyenin paneline ve mobil uygulamasına anında iletilir.'],
                    ['title' => '3. Sahada Müdahale ve Durum Güncelleme', 'body' => 'Teknisyen binaya ulaştığında işi başlatır, yapılan müdahaleyi ve kullanılan bilgileri not ederek arızayı tamamlar.'],
                    ['title' => '4. Kapanış ve Geriye Dönük Analiz', 'body' => 'Kapanan arızalar bina geçmişinde saklanır. İstatistik ekranından açık, devam eden ve tamamlanan arızaları tek bakışta izleyin.'],
                ],
                'mobile' => [
                    'Teknisyen mobil uygulamasında "Arıza Bildirimlerim" sekmesinde yalnızca kendisine atanan arızaları öncelik sırasıyla görür. Bina adı, adres bilgisi, arıza açıklaması ve eklenen fotoğraflar tek ekranda yer alır.',
                    'Teknisyen sahada tek dokunuşla "İşe Başla" ve "Tamamla" adımlarını uygular. Ofis tarafı teknisyeni telefonla arayıp durum sormadan arızanın hangi aşamada olduğunu anlık olarak görür.',
                ],
                'faqs' => [
                    ['question' => 'Arıza kaydına fotoğraf eklenebilir mi?', 'answer' => 'Evet. Arıza bildirimi oluşturulurken veya saha müdahalesi sırasında fotoğraf eklenebilir; böylece ofis ve teknisyen aynı görseli görür.'],
                    ['question' => 'Arızayı teknisyene atadıktan sonra durumunu nasıl takip ederiz?', 'answer' => 'Teknisyen mobil veya web panelinden işe başlama ve tamamlama adımlarını güncelledikçe durum ofis ekranında anlık olarak değişir.'],
                    ['question' => 'Arıza kaydından doğrudan bakım kaydı açılabilir mi?', 'answer' => 'Evet. Arıza incelemesi sonrasında ek bakım gerekiyorsa arıza detayı içinden doğrudan bakım kaydı oluşturabilirsiniz.'],
                    ['question' => 'Bina yöneticileri kendi binalarının arıza durumunu görebilir mi?', 'answer' => 'Evet. Müşteri portalı aktif edilen binalarda yöneticiler yalnızca kendi binalarına ait açık arızaları ve bakım geçmişini görüntüleyebilir.'],
                ],
            ],

            'qr-etiket-takibi' => [
                'slug' => 'qr-etiket-takibi',
                'short_title' => 'QR & Etiket Takibi',
                'h1' => 'Asansör QR ve Etiket Takip Programı',
                'meta_title' => 'Asansör QR ve Etiket Takip Programı | ProAsLift',
                'meta_description' => 'Bina ve asansör kayıtları, mobil QR kod okutma, periyodik muayene etiketi süre takibi, dijital DTR ve kurtarma formu süreçlerini tek panelde yönetin.',
                'eyebrow' => 'Modül • Bina, QR, Etiket & Mevzuat Belgeleri',
                'lead' => 'Bina ve asansör künyelerini, yeşil/mavi/sarı/kırmızı muayene etiketlerini, DTR ve kurtarma formlarını düzenli takip edin; mobil QR okutma ile bina bilgisine anında ulaşın.',
                'lastmod' => self::LASTMOD,
                'mockup_title' => 'Etiket, QR ve Resmi Belge Takibi',
                'mockup_cards' => [
                    ['title' => 'Bina & Asansör Künyesi', 'desc' => 'Adres, yönetici, asansör kodu ve belge arşivi tek profilde.'],
                    ['title' => 'Mobil QR Kod Okutma', 'desc' => 'Sahada asansör kodunu veya QR etiketini okutarak bina kartına ulaşın.'],
                    ['title' => 'Muayene Etiketi Takibi', 'desc' => 'Yeşil, mavi, sarı ve kırmızı etiket süreleri ve bitiş uyarıları.'],
                    ['title' => 'Dijital DTR & Kurtarma Formu', 'desc' => 'Durum Tespit Raporu ve kurtarma formlarını dijital olarak kaydedin.'],
                ],
                'problem' => [
                    'Asansör bakım firmaları her bina için yalnızca aylık bakım değil; aynı zamanda yıllık periyodik kontrol etiketlerini (yeşil, mavi, sarı, kırmızı), süre sonlarını, Durum Tespit Raporu (DTR) ve kurtarma formlarını da düzenli tutmak zorundadır.',
                    'Kırmızı veya sarı etiketli asansörlerdeki yasal sürelerin kaçırılması, asansörün mühürlenmesine kadar giden ciddi aksaklıklara yol açabilir. Ayrıca sahadaki teknisyen binaya vardığında doğru asansörün geçmişine ve belgelerine hızlıca ulaşmakta zorlanabilir.',
                    'Kağıt klasörlerde saklanan muayene raporları ve kurtarma formları denetim veya bina yöneticisi talebi anında hızla bulunamaz; bu da ofis ekibinin gereksiz yere zaman kaybetmesine neden olur.',
                ],
                'solution' => [
                    'ProAsLift QR ve Etiket Takibi modülü, bina/asansör kayıtlarını ve mevzuata bağlı belge süreçlerini tek merkezde toplar. Her asansör için mevcut etiket rengi, muayene tarihi, geçerlilik süresi ve tamamlama/mühürleme durumları kayıt altında tutulur.',
                    'Yaklaşan etiket süreleri için bildirim ve eskalasyon takibi yapılır. Aynı zamanda Durum Tespit Raporu (DTR) ve kurtarma formları hem ofisten hem de sahadan teknisyen tarafından dijital olarak doldurulup bina dosyasında saklanabilir.',
                    'Bina bazlı etiket tarihçesi ve rapor ekranı sayesinde hangi binaların takip kontrolüne yaklaştığı tek ekrandan görülür; böylece sarı veya kırmızı etiketli asansörler için parça teklifi ve saha planlaması zamanında yapılır.',
                ],
                'steps' => [
                    ['title' => '1. Bina ve Asansör Künyelerini Kaydedin', 'body' => 'Bina bilgileri, yönetici iletişim detayları, adres koordinatları ve asansör kodlarını sisteme girin.'],
                    ['title' => '2. Muayene Etiketi Kaydını Oluşturun', 'body' => 'Periyodik kontrol sonrasında verilen yeşil, mavi, sarı veya kırmızı etiket bilgilerini ve tarihlerini kaydedin.'],
                    ['title' => '3. DTR ve Kurtarma Formlarını Dijitalleştirin', 'body' => 'Sahadaki durum tespitlerini DTR ve kurtarma formu ekranlarından kaydederek bina belgeleriyle ilişkilendirin.'],
                    ['title' => '4. Süre Uyarıları ve QR ile Hızlı Erişim', 'body' => 'Süresi yaklaşan etiketleri rapor ekranından izleyin; sahada mobil QR okutma ile doğru binanın tüm kayıtlarını saniyeler içinde açın.'],
                ],
                'mobile' => [
                    'Teknisyenler ProAsLift mobil uygulaması üzerinden asansördeki QR kodu okutarak ilgili binanın ve asansörün kartına doğrudan ulaşabilir. Etiket geçmişi, açık bakımlar ve kayıtlı belgeler anında ekrana gelir.',
                    'Ayrıca teknisyenler sahadayken yeni etiket kaydı girebilir, DTR veya kurtarma formu oluşturabilir. Böylece ofise dönmeden tüm mevzuat kayıtları güncel kalır.',
                ],
                'faqs' => [
                    ['question' => 'Hangi asansör muayene etiketlerini takip edebiliriz?', 'answer' => 'Yeşil, mavi, sarı ve kırmızı asansör muayene etiketlerinin tamamı tarih, durum ve bina geçmişiyle birlikte takip edilebilir.'],
                    ['question' => 'Mobil uygulamada QR kod okutma nasıl çalışır?', 'answer' => 'Teknisyen mobil uygulamadan QR kodu okuttuğunda sistem asansör kodu veya bina kimliği üzerinden eşleştirme yaparak doğrudan ilgili bina ve asansör bilgilerini açar.'],
                    ['question' => 'DTR ve kurtarma formlarını teknisyenler doldurabilir mi?', 'answer' => 'Evet. Saha personeli kendi panelinden ve mobil uygulamadan Durum Tespit Raporu (DTR) ve kurtarma formu kaydı oluşturabilir.'],
                    ['question' => 'Bir binanın geçmiş tüm etiket kayıtlarını görebilir miyiz?', 'answer' => 'Evet. Her bina için geçmiş etiket kayıtları, tamamlama ve mühürleme durumları tarihçeli olarak saklanır ve raporlanabilir.'],
                ],
            ],

            'teklif-onayi' => [
                'slug' => 'teklif-onayi',
                'short_title' => 'Teklif Onayı',
                'h1' => 'Asansör Teklif Hazırlama ve Onay Programı',
                'meta_title' => 'Asansör Teklif Hazırlama ve Online Onay Programı | ProAsLift',
                'meta_description' => 'Asansör tamir, revizyon ve yedek parça tekliflerini PDF oluşturun, müşteriye linkle gönderin; tek tıkla alınan onayı cari alacağa dönüştürün.',
                'eyebrow' => 'Modül • Teklif & Müşteri Onayı',
                'lead' => 'Parça değişimi, revizyon veya bakım tekliflerini düzenli PDF formatında hazırlayın; bina yöneticisinin tek tıkla linkten onaylamasını sağlayın.',
                'lastmod' => self::LASTMOD,
                'mockup_title' => 'Dijital Teklif ve Onay Süreci',
                'mockup_cards' => [
                    ['title' => 'Hızlı Teklif Oluşturma', 'desc' => 'Bina seçimi, kalem/tutar ekleme ve otomatik toplam hesabı.'],
                    ['title' => 'PDF Teklif Çıktısı', 'desc' => 'Firma bilgilerinizle düzenli, paylaşmaya hazır PDF teklif belgesi.'],
                    ['title' => 'Linkten Müşteri Onayı', 'desc' => 'Müşteri uygulama kurmadan özel bağlantıdan teklifi onaylar veya reddeder.'],
                    ['title' => 'Tek Tıkla Alacağa Dönüştür', 'desc' => 'Onaylanan teklifi doğrudan finansal alacak kaydına aktarın.'],
                ],
                'problem' => [
                    'Asansör bakım ve servis işlerinde parça değişimi veya revizyon gerektiğinde teklifler genellikle Word veya Excel dosyalarıyla hazırlanıp WhatsApp üzerinden gönderilir. Müşterinin sözlü onayı sonradan ihtilafa dönüşebilir; hangi teklifin onaylandığı, hangisinin beklediği kolayca unutulur.',
                    'Onaylanan bir teklifin muhasebe veya alacak listesine manuel olarak yeniden girilmesi hem zaman kaybına hem de tutar hatalarına neden olur. Özellikle sarı ve kırmızı etiket sonrası acil revizyon süreçlerinde teklif onayının gecikmesi tüm saha planını aksatır.',
                    'Bina yöneticileri de apartman yönetim kurulu veya sakinlerle paylaşabilecekleri düzenli, okunaklı ve kurumsal bir teklif belgesi görmek ister; dağınık mesajlar karar sürecini uzatır.',
                ],
                'solution' => [
                    'ProAsLift Teklif Onayı modülü, teklif hazırlama, müşteri onayı alma ve finansal takibe aktarma adımlarını tek bir zincirde birleştirir. Panelden kalem bazlı teklif oluşturur, PDF çıktısını alabilir ve müşteriye özel güvenli onay bağlantısını iletebilirsiniz.',
                    'Bina yöneticisi kendisine gönderilen bağlantıyı açtığında teklif detaylarını net biçimde görür ve tek tıkla onay veya ret yanıtı verir. Onaylanan teklifi tek butonla firmanızın alacak kayıtlarına dönüştürebilirsiniz.',
                    'Tüm teklifler taslak, gönderildi, onaylandı, reddedildi ve iptal durumlarıyla takip edilir. Böylece bekleyen teklifleri düzenli aralıklarla hatırlatabilir, onaylanan işlerin malzeme ve teknisyen planlamasını gecikmeden başlatabilirsiniz.',
                ],
                'steps' => [
                    ['title' => '1. Teklifi Kalem Kalem Oluşturun', 'body' => 'İlgili binayı seçin, malzeme ve işçilik kalemlerini girin. Sistem toplam tutarı otomatik hesaplar.'],
                    ['title' => '2. PDF İndirin veya Onay Linkini Paylaşın', 'body' => 'Teklifi "Gönderildi" durumuna alın, PDF olarak paylaşın veya müşteriye özel onay bağlantısını gönderin.'],
                    ['title' => '3. Müşteri Linkten Onaylasın', 'body' => 'Bina yöneticisi hiçbir üyelik gerektirmeden tarayıcı üzerinden teklif detaylarını inceleyip onay verir.'],
                    ['title' => '4. Onaylanan Teklifi Alacağa Çevirin', 'body' => 'Onay durumu panelinize anında yansır. Tek tıkla teklifi cari/alacak kaydına dönüştürerek tahsilat sürecini başlatın.'],
                ],
                'mobile' => [
                    'Müşteriler (bina yöneticileri) kendilerine ulaşan teklif bağlantısını telefonlarındaki tarayıcıdan sorunsuz biçimde açabilir; mobil uyumlu ekranda tüm kalemleri ve toplam tutarı inceleyip tek dokunuşla onaylayabilir.',
                    'Firma yöneticileri ise web ve mobil taraftan tekliflerin güncel durumunu (taslak, gönderildi, onaylandı, reddedildi, iptal) takip ederek saha planlamasını gecikmeden yapabilir.',
                ],
                'faqs' => [
                    ['question' => 'Müşterinin teklifi onaylamak için uygulama indirmesi gerekiyor mu?', 'answer' => 'Hayır. Müşteriye özel üretilen güvenli bağlantı üzerinden telefon veya bilgisayar tarayıcısından doğrudan onay verilebilir.'],
                    ['question' => 'Teklifleri PDF olarak indirebilir miyiz?', 'answer' => 'Evet. Hazırlanan her teklif düzenli PDF belgesi olarak indirilebilir ve yazdırılabilir.'],
                    ['question' => 'Onaylanan teklif finansal kayıtlara otomatik aktarılabilir mi?', 'answer' => 'Evet. Onaylanan teklif detay ekranındaki tek butonla doğrudan alacak kaydına dönüştürülebilir.'],
                    ['question' => 'Reddedilen veya iptal edilen teklifler sistemde saklanır mı?', 'answer' => 'Evet. Tüm teklifler durum bilgisiyle birlikte arşivlenir; böylece bina bazında teklif geçmişinizi her zaman görebilirsiniz.'],
                ],
            ],

            'cari-tahsilat' => [
                'slug' => 'cari-tahsilat',
                'short_title' => 'Cari & Tahsilat',
                'h1' => 'Asansör Firmaları İçin Cari ve Tahsilat Programı',
                'meta_title' => 'Asansör Firmaları İçin Cari ve Tahsilat Programı | ProAsLift',
                'meta_description' => 'Asansör bakım firmaları için cari hesap, alacak-borç, düzenli ödeme, çek-senet, gün sonu ve kâr-maliyet takibi. Teknisyen rolünde finans gizlidir.',
                'eyebrow' => 'Modül • Finans, Cari & Tahsilat',
                'lead' => 'Bina bakım aidatlarını, parça satış alacaklarını, giderlerinizi, çek-senetlerinizi ve gün sonu kasanızı tek finansal panelden kontrol edin.',
                'lastmod' => self::LASTMOD,
                'mockup_title' => 'Birleşik Cari ve Finans Paneli',
                'mockup_cards' => [
                    ['title' => 'Birleşik Cari Görünümü', 'desc' => 'Müşteri, tedarikçi ve personel bakiyelerini tek ekranda görün.'],
                    ['title' => 'Alacak, Borç & Düzenli Ödeme', 'desc' => 'Aylık bakım alacakları, tahsilat girişleri ve ödeme dekontları.'],
                    ['title' => 'Çek-Senet & Gün Sonu', 'desc' => 'Vade takibi, gün sonu PDF/Excel çıktısı ve kâr-maliyet raporu.'],
                    ['title' => 'Rol Bazlı Gizlilik', 'desc' => 'Teknisyen rolünde hiçbir finansal veri veya bakiye görünmez.'],
                ],
                'problem' => [
                    'Asansör bakım firmaları her ay çok sayıda binadan düzenli bakım ücreti tahsil ederken aynı zamanda parça tedarikçilerine ödeme yapar, çek-senet vadelerini ve personel giderlerini yönetir. Bu kayıtlar ayrı defterlerde veya genel amaçlı tablolarda tutulduğunda hangi binanın kaç aylık borcu olduğu ve nakit akışının ne durumda olduğu net görülemez.',
                    'Öte yandan sahadaki teknisyenlerin yalnızca operasyon verilerini görmesi, şirket finansallarının ve müşteri bakiyelerinin gizli kalması kritik bir güvenlik ihtiyacıdır. Bina yöneticilerinin gönderdiği banka dekontlarının ayrı mesajlarda kalması da ay sonu mutabakatını zorlaştırır.',
                ],
                'solution' => [
                    'ProAsLift Cari ve Tahsilat modülü, asansör firmalarının gelir-gider, alacak-borç, düzenli ödeme, çek-senet ve bina bazlı ödeme dekontu süreçlerini tek çatı altında toplar. Birleşik Cariler ekranında müşteri, tedarikçi ve personel bakiyelerini anında izleyebilirsiniz.',
                    'Gün sonu raporları PDF veya Excel olarak dışa aktarılabilir; Kâr-Maliyet raporu ile operasyonel kârlılığınızı ölçebilirsiniz. Ayrıca rol bazlı yetkilendirme sayesinde finansal ekranlara yalnızca yetkili firma yöneticileri erişebilir; çalışan rolünde tüm finansal veriler gizlidir.',
                    'Onaylanan müşteri teklifleri tek tıkla alacak kaydına dönüştürülebilir; düzenli aylık bakım ödemeleri ve bina ödeme dekontları doğrudan ilgili bina kaydına işlenerek temiz bir finansal arşiv oluşturulur.',
                ],
                'steps' => [
                    ['title' => '1. Hesapları ve Alacak/Borç Kayıtlarını Tanımlayın', 'body' => 'Kasa/banka hesaplarınızı oluşturun; bina bakım alacaklarını, düzenli ödemeleri veya onaylanan tekliflerden doğan tahsilatları kaydedin.'],
                    ['title' => '2. Tahsilat ve Ödeme Dekontlarını İşleyin', 'body' => 'Gelen ödemeleri tek tıkla tahsilat olarak işleyin, bina bazında ödeme dekontlarını sisteme yükleyin ve aylık ödeme durumlarını takip edin.'],
                    ['title' => '3. Çek-Senet ve Cari Bakiyeleri İzleyin', 'body' => 'Çek-senet vadelerini ve durumlarını güncelleyin; birleşik cariler sayfasından tüm bakiyeleri tek bakışta kontrol edin.'],
                    ['title' => '4. Gün Sonu ve Kâr-Maliyet Raporları Alın', 'body' => 'Dönemsel finansal raporları, gün sonu PDF/Excel özetlerini ve kâr-maliyet analizlerini istediğiniz an dışa aktarın.'],
                ],
                'mobile' => [
                    'Firma yöneticileri (Admin rolü) mobil uygulama üzerinden güncel finansal özetlere ve tahsilat hareketlerine her yerden ulaşabilir; ofis dışındayken bile kasa ve alacak durumunu kontrol edebilir.',
                    'Saha teknisyenlerinin mobil uygulamasında ise finansal modüller ve tutarlar tamamen kapalıdır. Böylece veri gizliliği korunurken teknisyen yalnızca kendi saha görevlerine odaklanır.',
                ],
                'faqs' => [
                    ['question' => 'Teknisyenler firmanın gelir-gider veya alacak bilgilerini görebilir mi?', 'answer' => 'Hayır. ProAsLift rol bazlı yetkilendirme ile çalışır; çalışan (teknisyen) rolündeki kullanıcılar finansal ekranlara ve müşteri bakiyelerine erişemez.'],
                    ['question' => 'Çek ve senet takibi yapabilir miyiz?', 'answer' => 'Evet. Çek & Senet modülü üzerinden portföyünüzdeki çek ve senetleri kaydedebilir, vade ve tahsilat durumlarını güncelleyebilirsiniz.'],
                    ['question' => 'Binaların aylık ödeme durumunu ve dekontlarını saklayabilir miyiz?', 'answer' => 'Evet. Bina bazında aylık ödeme durumu işaretlenebilir ve ödeme dekontları ilgili binanın belgelerine yüklenebilir.'],
                    ['question' => 'Gün sonu ve finansal raporları Excel veya PDF olarak alabilir miyiz?', 'answer' => 'Evet. Gün sonu özetleri hem PDF hem Excel formatında indirilebilir; ayrıca kâr-maliyet ve dönemsel finansal raporlara ulaşabilirsiniz.'],
                ],
            ],

            'rota-planlama' => [
                'slug' => 'rota-planlama',
                'short_title' => 'Rota Planlama',
                'h1' => 'Asansör Teknisyen Rota Planlama Programı',
                'meta_title' => 'Asansör Teknisyen Rota Planlama Programı | ProAsLift',
                'meta_description' => 'GPS veya depo başlangıçlı akıllı rota planlayıcı ile asansör teknisyenlerinin günlük bakım binalarını en yakından en uzağa otomatik sıralayın.',
                'eyebrow' => 'Modül • Akıllı Saha Rotası',
                'lead' => 'Teknisyenlerin gün içinde gideceği binaları GPS konumuna veya depo adresine göre en yakından en uzağa otomatik sıralayın, yakıt ve zaman tasarrufu sağlayın.',
                'lastmod' => self::LASTMOD,
                'mockup_title' => 'Akıllı Rota Planlayıcı',
                'mockup_cards' => [
                    ['title' => 'GPS veya Depo Başlangıcı', 'desc' => 'Başlangıç noktasını teknisyenin anlık konumu veya firma deposu olarak seçin.'],
                    ['title' => 'En Yakından En Uzağa Sıralama', 'desc' => 'Seçilen binalar mesafeye göre otomatik optimize edilir.'],
                    ['title' => 'Google Maps Çoklu Durak', 'desc' => 'Oluşturulan rotayı tek dokunuşla Google Maps navigasyona aktarın.'],
                    ['title' => 'Yönetici & Teknisyen Kullanımı', 'desc' => 'Hem ofisten planlama hem de sahada teknisyenin kendi rotasını kurması.'],
                ],
                'problem' => [
                    'Şehrin farklı mahallelerine dağılmış binalarda bakım yapan teknisyenler, günün sırasını rastgele belirlediğinde gereksiz kilometre yapar, trafikte zaman kaybeder ve gün içinde tamamlayabileceği bakım sayısı düşer.',
                    'Yeni işe başlayan bir teknisyenin bina adreslerini tek tek haritaya yazması hem yavaş hem de hataya açıktır. Yakıt maliyetlerinin arttığı bir ortamda plansız saha güzergahları doğrudan firma kârlılığını etkiler.',
                    'Ayrıca gün ortasında acil bir arıza çıktığında veya bakım listesine yeni bir bina eklendiğinde güzergahın yeniden düzenlenmesi kağıt listelerle neredeyse imkansız hale gelir.',
                ],
                'solution' => [
                    'ProAsLift Akıllı Rota Planlayıcı, binaların kayıtlı konum bilgilerini kullanarak teknisyenin günlük güzergahını en verimli sıraya dizer. Başlangıç noktası olarak teknisyenin mevcut GPS konumu ya da firmanın depo/ofis adresi seçilebilir.',
                    'Sistem seçilen binaları en yakından en uzağa doğru otomatik sıralar ve tek dokunuşla Google Maps üzerinde çoklu duraklı navigasyon başlatılmasını sağlar. Hem firma yöneticisi ofisten rota çıkarabilir hem de teknisyen kendi ekranından günlük rotasını planlayabilir.',
                    'Böylece her teknisyen sabah işe başlarken hangi sırayla ilerleyeceğini net biçimde bilir, gereksiz yol ve yakıt tüketimi azalır ve yeni başlayan saha personeli bile ilk günden verimli çalışır.',
                ],
                'steps' => [
                    ['title' => '1. Bina Konumlarını Kaydedin', 'body' => 'Bina ekleme veya düzenleme ekranından binaların adres ve koordinat bilgilerini kaydedin.'],
                    ['title' => '2. Günün Binalarını Seçin', 'body' => 'Rota Planlayıcı ekranında o gün bakım veya müdahale yapılacak binaları işaretleyin.'],
                    ['title' => '3. Başlangıç Noktasını Belirleyin', 'body' => 'Mevcut GPS konumunuzu veya firma depo adresini başlangıç noktası seçerek otomatik sıralamayı çalıştırın.'],
                    ['title' => '4. Google Maps ile Yola Çıkın', 'body' => 'Oluşan en verimli sırayı tek dokunuşla Google Maps çoklu duraklı rota olarak açın ve sahada hızla ilerleyin.'],
                ],
                'mobile' => [
                    'Teknisyenler mobil uygulama üzerinden kendilerine atanan bakım binalarını rota planlayıcıda görebilir, anlık GPS konumlarına göre en yakın binadan başlayarak güzergah oluşturabilir.',
                    'Tek dokunuşla Google Maps açıldığı için adres kopyala-yapıştır yapmaya gerek kalmaz; teknisyen tüm gün boyunca sıralı duraklar arasında kesintisiz hareket eder.',
                ],
                'faqs' => [
                    ['question' => 'Rota planlayıcı hangi harita uygulamasıyla çalışır?', 'answer' => 'Oluşturulan çoklu duraklı rota tek dokunuşla Google Maps navigasyona aktarılır.'],
                    ['question' => 'Teknisyenler kendi günlük rotasını oluşturabilir mi?', 'answer' => 'Evet. Hem firma yöneticisi panelinden hem de teknisyenin kendi web ve mobil ekranından rota planlama yapılabilir.'],
                    ['question' => 'Başlangıç noktası olarak şirket deposunu seçebilir miyiz?', 'answer' => 'Evet. Rota başlangıcı olarak teknisyenin anlık GPS konumu ya da kayıtlı depo/firma adresi tercih edilebilir.'],
                    ['question' => 'Rota planlaması için tüm binaların koordinatı gerekli mi?', 'answer' => 'En doğru mesafe sıralaması için binaların adres/koordinat bilgilerinin kayıtlı olması gerekir; bina kaydı sırasında kolayca güncellenebilir.'],
                ],
            ],

            'depo' => [
                'slug' => 'depo',
                'short_title' => 'Depo & Stok',
                'h1' => 'Asansör Depo ve Yedek Parça Stok Programı',
                'meta_title' => 'Asansör Depo ve Yedek Parça Stok Programı | ProAsLift',
                'meta_description' => 'Asansör yedek parça ve malzeme stoklarınızı takip edin, toplu stok güncelleyin, PDF/Excel çıktı alın ve teknisyenlere salt-okunur saha görünümü sunun.',
                'eyebrow' => 'Modül • Depo & Yedek Parça',
                'lead' => 'Asansör yedek parçalarını, malzeme stok miktarlarını ve toplu güncellemeleri tek depo panelinde yönetin; teknisyenler sahadan stok durumunu anında kontrol etsin.',
                'lastmod' => self::LASTMOD,
                'mockup_title' => 'Depo ve Yedek Parça Yönetimi',
                'mockup_cards' => [
                    ['title' => 'Yedek Parça Kataloğu', 'desc' => 'Tüm asansör parçaları, stok adetleri ve ürün detayları tek listede.'],
                    ['title' => 'Toplu Stok Güncelleme', 'desc' => 'Sayım sonrası stok miktarlarını tek ekranda hızlıca güncelleyin.'],
                    ['title' => 'PDF & Excel Stok Çıktısı', 'desc' => 'Güncel depo stok listesini tek tıkla PDF veya Excel olarak alın.'],
                    ['title' => 'Saha Salt-Okunur Erişim', 'desc' => 'Teknisyen depoda parça var mı diye sahadan anında kontrol eder.'],
                ],
                'problem' => [
                    'Asansör bakım ve arıza müdahalelerinde sık kullanılan kontaktör, buton, fotosel, kilit, halat veya kart gibi yedek parçaların depoda kaç adet kaldığı çoğu zaman göz kararı takip edilir. Arıza anında deponun boş çıkması müşteriyi bekletir ve acil tedarik maliyetini artırır.',
                    'Teknisyenler sahadayken bir parçanın depoda bulunup bulunmadığını öğrenmek için sürekli ofisi veya depocuyu aramak zorunda kalır. Sayım dönemlerinde ise kağıt listelerle onlarca yedek parçanın adetini güncellemek ciddi zaman alır.',
                    'Stok verileri güncel olmadığında aynı parça gereksiz yere tekrar sipariş edilebilir ya da kritik bir güvenlik bileşeni tükendiğinde ancak arıza anında fark edilir.',
                ],
                'solution' => [
                    'ProAsLift Depo ve Stok modülü, tüm yedek parça envanterinizi düzenli bir dijital katalogda toplar. Firma yöneticisi yeni ürün ekleyebilir, stok hareketlerini izleyebilir ve sayım dönemlerinde Toplu Stok Güncelleme ekranıyla onlarca kalemi dakikalar içinde güncelleyebilir.',
                    'Güncel depo listesi tek tıkla PDF veya Excel formatında dışa aktarılabilir. Teknisyenler ise kendi panellerinden ve mobil uygulamadan depodaki ürünlerin stok durumunu salt-okunur olarak görüntüleyebilir; böylece telefon trafiği azalır ve stok verilerinin güvenliği korunur.',
                    'Düzenli stok takibi sayesinde tedarik kararları tahmine değil gerçek adetlere dayanır; hem saha müdahale hızı artar hem de depo maliyetleri kontrol altında tutulur.',
                ],
                'steps' => [
                    ['title' => '1. Yedek Parça ve Malzemeleri Ekleyin', 'body' => 'Depo modülünde sık kullandığınız tüm asansör parçalarını başlangıç stok miktarlarıyla kaydedin.'],
                    ['title' => '2. Toplu Stok Ekranıyla Hızlı Sayım Yapın', 'body' => 'Periyodik sayımlarda veya yeni malzeme girişinde toplu stok güncelleme ekranından adetleri tek seferde düzenleyin.'],
                    ['title' => '3. Teknisyenlerin Sahadan Kontrol Etmesini Sağlayın', 'body' => 'Teknisyenler değiştirme gereken bir parçanın depoda olup olmadığını kendi ekranlarından anında görür.'],
                    ['title' => '4. PDF ve Excel Stok Raporu Alın', 'body' => 'Tedarik planlaması ve muhasebe kontrolü için güncel stok listesini PDF veya Excel olarak dışa aktarın.'],
                ],
                'mobile' => [
                    'ProAsLift mobil uygulamasında teknisyenler Depo bölümüne girerek yedek parçaları arayabilir ve mevcut stok durumunu sahadan çıkmadan kontrol edebilir.',
                    'Firma yöneticileri ise mobil uygulama üzerinden depo ürünlerini görüntüleyebilir, yeni ürün ekleyebilir ve stok bilgilerini ofise dönmeden güncelleyebilir.',
                ],
                'faqs' => [
                    ['question' => 'Stok sayımında ürünleri tek tek açmadan güncelleyebilir miyiz?', 'answer' => 'Evet. Toplu Stok Güncelleme sayfası sayesinde tüm depo kalemlerinin adetlerini tek bir listede hızlıca güncelleyebilirsiniz.'],
                    ['question' => 'Teknisyenler depo stok adetlerini değiştirebilir mi?', 'answer' => 'Hayır. Teknisyen rolünde depo ekranı salt-okunurdur; saha personeli parçanın depoda olup olmadığını görür ancak stok kaydını değiştiremez.'],
                    ['question' => 'Depo listesini Excel veya PDF olarak indirebilir miyiz?', 'answer' => 'Evet. Güncel depo stok listesi tek tıkla hem PDF hem Excel formatında dışa aktarılabilir.'],
                    ['question' => 'Depo modülü mobil uygulamada kullanılabiliyor mu?', 'answer' => 'Evet. Yöneticiler mobilde tam depo yönetimi yapabilir, teknisyenler ise sahada anlık stok kontrolü gerçekleştirebilir.'],
                ],
            ],
        ];
    }

    public function findModule(string $slug): ?array
    {
        return $this->modules()[$slug] ?? null;
    }

    public function blogPosts(): array
    {
        return [
            'asansor-bakim-takibi-excelde-nasil-yapilir' => [
                'slug' => 'asansor-bakim-takibi-excelde-nasil-yapilir',
                'title' => "Asansör Bakım Takibi Excel'de Nasıl Yapılır? (ve Neden Yetmez)",
                'meta_title' => "Asansör Bakım Takibi Excel'de Nasıl Yapılır? (Neden Yetmez) | ProAsLift",
                'meta_description' => "Asansör bakım firmaları için Excel ile aylık bakım tablosu kurulumu, gizli operasyon riskleri ve profesyonel bakım yazılımına geçiş zamanı rehberi.",
                'excerpt' => "Yeni kurulan asansör firmalarının ilk tercihi olan Excel tablosu nasıl kurulur, hangi bina sayısından sonra operasyonel riske dönüşür ve dijital sisteme geçişte neler değişir?",
                'author' => 'Batuhan Harmanşah',
                'author_role' => 'Yazılım Mühendisi • Harmanşah Yazılım Kurucusu',
                'published_at' => '2026-12-11',
                'published_display' => '11 Aralık 2026',
                'reading_time' => '6 dk okuma',
                'category' => 'Operasyon & Verimlilik',
                'sections' => [
                    [
                        'heading' => 'Asansör Firmaları Neden Önce Excel ile Başlar?',
                        'paragraphs' => [
                            'Asansör bakım ve servis sektöründe işe yeni başlayan ya da 10–25 bina yöneten pek çok firma ilk aşamada Microsoft Excel veya Google E-Tablolar kullanır. Bunun çok anlaşılır nedenleri vardır: ek bir yazılım maliyeti gerektirmez, hemen her bilgisayarda yüklüdür ve birkaç sütun açarak kısa sürede bir bina listesi oluşturulabilir.',
                            'Doğru kurgulanan bir Excel dosyası, ilk dönemlerde hangi binada kaç asansör olduğunu ve o ay bakım yapılıp yapılmadığını görmeye yardımcı olabilir. Ancak Excel’in bir bakım yönetim yazılımı olmadığını, yalnızca statik bir tablo aracı olduğunu en baştan bilmek gerekir. Bu rehberde önce Excel ile temel bir takip şablonunun nasıl kurulacağını, ardından firma büyüdükçe Excel’in neden yetersiz kaldığını somut operasyon örnekleriyle ele alıyoruz.',
                        ],
                    ],
                    [
                        'heading' => "Excel'de Temel Asansör Bakım Takip Tablosu Nasıl Kurulur?",
                        'paragraphs' => [
                            'Eğer henüz bir yazılıma geçmediyseniz ve mevcut binalarınızı düzenli bir Excel tablosuna almak istiyorsanız, verilerinizi tek bir karmaşık sayfa yerine en az üç ayrı sekmede (sheet) tutmanız gerekir: Binalar, Aylık Bakım Takibi ve Arıza/Tahsilat.',
                            'Binalar sekmesinde şu sütunların yer alması temel düzeni sağlar: Bina Adı, İlçe/Mahalle, Açık Adres, Asansör Sayısı, Yönetici Ad Soyad, Yönetici Telefonu, Etiket Rengi, Son Periyodik Kontrol Tarihi ve Aylık Bakım Ücreti. Bu sekme firmanızın ana rehberi olarak kalmalıdır.',
                            'Aylık Bakım Takibi sekmesinde ise her ay için ayrı bir sütun (Ocak, Şubat, Mart…) açılır ve bakım tamamlandıkça ilgili hücreye bakım tarihi ile işlemi yapan teknisyenin adı yazılır. Koşullu biçimlendirme kullanarak içinde bulunulan ayda boş kalan hücreleri kırmızı, tamamlananları yeşil göstermek görsel takip açısından işe yarar.',
                            'Üçüncü sekmede ise arıza kayıtları ve aylık tahsilat durumu tutulabilir. Bu yapıyı haftalık olarak yedeklemek ve dosyayı tek bir kişinin düzenlemesi, veri bozulmalarını bir süre daha geciktirebilir.',
                        ],
                    ],
                    [
                        'heading' => "Excel Ne Zaman ve Neden Yetmez Hale Gelir?",
                        'paragraphs' => [
                            'Bina sayısı 30–40 bandını aştığında veya sahada birden fazla teknisyen çalışmaya başladığında Excel tablosu hızla bir yardımcı olmaktan çıkıp günlük iş yükünün kendisine dönüşür. Bunun başlıca altı temel nedeni vardır:',
                            '1. Saha ile ofis arasında canlı bağlantı yoktur: Teknisyen binada bakımı bitirdiğinde Excel dosyasına doğrudan, düzenli bir form dolduramaz. Sonuç olarak WhatsApp gruplarına mesajlar ve kağıt form fotoğrafları yağar; akşam ofisteki yetkili bu mesajları tek tek Excel’e geçirmek zorunda kalır.',
                            '2. Unutulan bakımlar ve etiket süreleri otomatik uyarmaz: Excel siz dosyayı açıp satırları tek tek incelemedikçe size yaklaşan bir sarı veya kırmızı etiket süresini, geciken bir aylık bakımı ya da vadesi gelen bir çeki hatırlatmaz. Gözden kaçan tek bir etiket süresi bina yöneticisiyle ciddi güven kaybına yol açabilir.',
                            '3. Rota planlaması yapılamaz: Excel’deki adres listesi size teknisyenin sabah depodan çıkıp hangi sırayla binalara giderse en az yakıtı harcayacağını söylemez. Teknisyen adresleri tek tek haritaya girer, ters güzergahlarda vakit kaybeder.',
                            '4. Teklif, onay ve tahsilat birbirinden kopuktur: Parça değişimi için Word’de teklif yazılır, WhatsApp’tan gönderilir, onay sözlü alınır, tahsilat başka bir Excel dosyasına işlenir. Ay sonunda hangi teklifin tahsilata döndüğünü bulmak saatler alır.',
                            '5. Rol bazlı yetkilendirme ve veri güvenliği yoktur: Excel dosyasını teknisyenle paylaşırsanız tüm müşteri listenizi, telefon numaralarını ve finansal rakamları da paylaşmış olursunuz. Paylaşmazsanız her bilgi için sizi aramak zorunda kalır. Üstelik yanlışlıkla silinen bir satır veya bozulan bir formül tüm ayın kaydını etkileyebilir.',
                            '6. Geriye dönük bina karnesi çıkarılamaz: Bir bina yöneticisi "Son 6 ayda asansörümüze hangi bakımlar yapıldı, hangi arızalar çıktı?" diye sorduğunda farklı dosyalardan ve WhatsApp geçmişinden bilgi toplamak kurumsal imajı zedeler.',
                        ],
                    ],
                    [
                        'heading' => 'Excel ile Özel Asansör Bakım Yazılımı Arasındaki Temel Farklar',
                        'paragraphs' => [
                            'Asansör bakım firmaları için özel geliştirilmiş bulut tabanlı bir yazılım (örneğin ProAsLift), Excel’in gerektirdiği manuel veri aktarımını tamamen ortadan kaldırır. Aylık Toplu Bakım Sihirbazı ile tüm binaların o ayki bakım planı birkaç saniyede oluşturulur ve teknisyenlerin mobil uygulamasına düşer.',
                            'Teknisyen sahada kontrol listesini telefonundan işaretleyip kaydettiğinde ofis ekranı anında güncellenir, PDF bakım raporu hazır olur ve istenirse bina yöneticisine SMS ile dijital onay bağlantısı gider. Aynı bina profili altında etiket süreleri, DTR ve kurtarma formları, arıza geçmişi, teklifler ve cari bakiyeler birbirine bağlı şekilde saklanır.',
                            'Üstelik rol bazlı erişim sayesinde teknisyen yalnızca kendi bakım, arıza, rota ve salt-okunur depo ekranlarını görür; firmanın finansal verileri yalnızca yöneticilere açık kalır. Mevcut Excel listeleriniz ise geçiş sürecinde sisteme toplu olarak aktarılabilir; yani bugüne kadar biriktirdiğiniz bina verilerini kaybetmeden dijitalleşebilirsiniz.',
                        ],
                    ],
                    [
                        'heading' => 'Ne Zaman Geçiş Yapmalısınız?',
                        'paragraphs' => [
                            'Eğer haftada birkaç saatinizi WhatsApp mesajlarından Excel’e bakım işlemekle geçiriyorsanız, teknisyenleriniz gün içinde sık sık adres veya bina bilgisi sormak için ofisi arıyorsa ya da ay sonunda hangi binadan tahsilat kaldığını net göremediğiniz anlar oluyorsa geçiş zamanı gelmiş demektir.',
                            'ProAsLift bulut tabanlı yapısı sayesinde ekstra sunucu kurulumu gerektirmez; mevcut Excel bina listenizle birkaç saat içinde canlı kullanıma geçebilirsiniz. Sayfanın altındaki formdan ücretsiz demo talep ederek sistemin firmanıza nasıl uyarlanacağını 15 dakikalık canlı tanıtımda inceleyebilirsiniz.',
                        ],
                    ],
                ],
                'faqs' => [
                    ['question' => "Mevcut Excel bina listemizi ProAsLift'e aktarabilir miyiz?", 'answer' => 'Evet. Mevcut Excel dosyalarınızdaki bina ve müşteri listelerini sisteme toplu olarak aktarmanıza yardımcı oluyoruz; verilerinizi baştan elle girmenize gerek kalmaz.'],
                    ['question' => 'Az sayıda binası olan bir firma için yazılıma geçmek erken mi?', 'answer' => 'Düzeni küçük ölçekte kurmak, bina sayısı arttığında yaşanacak veri dağınıklığını baştan önler. Teknisyen sayısı 1–2 olsa dahi mobil bakım raporu, etiket takibi ve teklif onayı ciddi zaman kazandırır.'],
                    ['question' => 'Excel yerine bulut yazılım kullanmak teknisyenler için zor olur mu?', 'answer' => 'Hayır. ProAsLift mobil arayüzü sahada hızlı kullanım için sade tasarlanmıştır; teknisyenler yalnızca kendi işlerini, rotalarını ve kontrol listesini görür.'],
                    ['question' => 'Bina yöneticileri de Excel yerine dijital rapor alabilir mi?', 'answer' => 'Evet. Tamamlanan bakımlar PDF rapor olarak paylaşılabilir, SMS onay linkiyle dijital onay alınabilir ve müşteri portalı üzerinden bina geçmişi şeffaf biçimde sunulabilir.'],
                ],
            ],

            'asansor-periyodik-kontrol-ve-etiket-takibi-rehberi' => [
                'slug' => 'asansor-periyodik-kontrol-ve-etiket-takibi-rehberi',
                'title' => 'Asansör Periyodik Kontrol ve Etiket Takibi: Bakım Firmaları İçin Rehber',
                'meta_title' => 'Asansör Periyodik Kontrol ve Etiket Takibi Rehberi | ProAsLift',
                'meta_description' => 'Asansör periyodik kontrol süreci, yeşil-mavi-sarı-kırmızı etiket anlamları, DTR/kurtarma formu düzeni ve bakım firmaları için dijital etiket takip rehberi.',
                'excerpt' => 'Asansör İşletme ve Bakım Yönetmeliği çerçevesinde aylık bakım ile yıllık periyodik kontrol farkı, etiket renklerinin operasyonel anlamı ve süre kaçırmadan takip yöntemleri.',
                'author' => 'Batuhan Harmanşah',
                'author_role' => 'Yazılım Mühendisi • Harmanşah Yazılım Kurucusu',
                'published_at' => '2026-12-11',
                'published_display' => '11 Aralık 2026',
                'reading_time' => '7 dk okuma',
                'category' => 'Mevzuat & Saha Yönetimi',
                'sections' => [
                    [
                        'heading' => 'Aylık Bakım ile Yıllık Periyodik Kontrol Arasındaki Fark',
                        'paragraphs' => [
                            'Asansör sektöründe bina yöneticilerinin en sık karıştırdığı iki kavram, yetkili bakım firmasının her ay yaptığı periyodik bakım ile A tipi muayene kuruluşlarının yılda bir kez gerçekleştirdiği periyodik kontroldür. Türkiye’de yürürlükte olan Asansör İşletme ve Bakım Yönetmeliği ile ilgili periyodik kontrol düzenlemeleri, can ve mal güvenliğini sağlamak amacıyla bu iki süreci birbirini tamamlayan ayrı sorumluluklar olarak tanımlar.',
                            'Aylık bakım, bina yöneticisinin sözleşme yaptığı yetkili asansör bakım firması tarafından düzenli olarak yürütülür; yağlama, temizlik, güvenlik devrelerinin kontrolü, ayarlar ve arıza önleyici müdahaleleri kapsar. Yıllık periyodik kontrol ise ilgili idarenin (belediye veya il özel idaresi) yetkilendirdiği A tipi muayene kuruluşu tarafından yapılır ve kontrol sonucunda asansöre durumunu gösteren renkli bilgi etiketi iliştirilir.',
                        ],
                    ],
                    [
                        'heading' => 'Asansör Bilgi Etiketleri Ne Anlama Gelir?',
                        'paragraphs' => [
                            'Periyodik kontrol sonucunda asansör kabinine yapıştırılan dört farklı renkli etiket, hem bina sakinleri hem de bakım firması için doğrudan bir eylem planı anlamına gelir. Bakım firmalarının bu etiketleri bina bazında düzenli kayıt altında tutması, hem yasal süreleri kaçırmamak hem de bina yöneticisine doğru teklif ve yönlendirme sunmak açısından kritik öneme sahiptir:',
                            'Yeşil Etiket (Kusursuz): Asansörün güvenli kullanıma uygun olduğunu gösterir. Standart aylık bakımlar düzenli şekilde devam eder ve bir sonraki yıllık periyodik kontrol tarihi takip edilir.',
                            'Mavi Etiket (Hafif Kusurlu): Asansörün kullanımında acil bir güvenlik riski bulunmamakla birlikte tespit edilen hafif uygunsuzlukların bir sonraki periyodik kontrole kadar giderilmesi beklenir. Bakım firması için bu eksikleri planlı bakım dönemine yayıp önceden tamamlamak müşteri memnuniyetini artırır.',
                            'Sarı Etiket (Kusurlu): Asansörde belirlenen kusurların mevzuatta öngörülen süre içinde giderilmesi gerekir. Bu süre içinde eksikler tamamlanıp takip kontrolü yapılmazsa asansörün kullanım dışı bırakılması riski doğar. Bakım firmasının sarı etiketli binaları öncelikli listeye alması, gerekli parça/revizyon teklifini hızlıca bina yöneticisinin onayına sunması büyük önem taşır.',
                            'Kırmızı Etiket (Güvensiz): Can ve mal güvenliği açısından yüksek risk taşıyan uygunsuzluklar tespit edilmiştir ve asansörün güvenli hale getirilinceye kadar kullanılmaması gerekir. Yönetmelik çerçevesinde belirlenen süre içinde uygunsuzluklar giderilmediğinde ilgili idare tarafından mühürleme süreci gündeme gelir. Bakım firmaları için kırmızı etiketli asansörler en yüksek öncelikli operasyon ve iletişim konusudur.',
                        ],
                    ],
                    [
                        'heading' => 'Bakım Firmalarının Etiket Takibinde Sık Yaptığı Hatalar',
                        'paragraphs' => [
                            'Sahada onlarca veya yüzlerce binaya hizmet veren firmalarda etiket takibinin aksaması genellikle teknik yetersizlikten değil, bilgi akışındaki kopukluktan kaynaklanır. En yaygın dört hata şunlardır:',
                            '1. Muayene raporunun yalnızca kağıt dosyada kalması: Bina yöneticisi veya muayene kuruluşundan gelen rapor ofiste bir klasöre konulduğunda, takip süresi yaklaştığında kimseye uyarı gitmez.',
                            '2. Teklif onay sürecinin uzaması: Sarı veya kırmızı etikette tespit edilen eksikler için hazırlanan revizyon teklifi bina yöneticisinden yazılı/dijital onay alamadan beklerse süre hızla daralır ve son hafta acil parça tedariki krizi yaşanır.',
                            '3. Saha ekibinin güncel etiket rengini bilmemesi: Teknisyen aylık bakıma gittiğinde binanın sarı veya kırmızı etiket sürecinde olduğunu göremezse öncelikli kontrol maddelerini atlayabilir.',
                            '4. DTR ve kurtarma formu kayıtlarının dağınık tutulması: Durum Tespit Raporu (DTR) ve kurtarma formları bina dosyasıyla ilişkilendirilmediğinde, denetim veya bina yöneticisi talebi anında belgelere hızlıca ulaşmak zorlaşır.',
                        ],
                    ],
                    [
                        'heading' => 'Dijital Etiket ve Belge Takibi Nasıl Kurgulanmalı?',
                        'paragraphs' => [
                            'Sağlıklı bir etiket takip düzeni için her binanın dijital künyesinde şu bilgiler tek ekranda bulunmalıdır: güncel etiket rengi, muayene tarihi, takip kontrolü için kalan süre, tespit edilen uygunsuzluk notları, sunulan teklifin onay durumu ve varsa mühürleme/tamamlama geçmişi.',
                            'ProAsLift’in Etiket Takibi ve Belge/Uygunluk modülleri tam olarak bu ihtiyaca göre tasarlanmıştır. Panelden ve mobil uygulamadan her bina için yeşil, mavi, sarı veya kırmızı etiket kaydı açılabilir; tamamlandı veya mühürlendi durumları tarihçeli olarak işlenebilir. Süresi yaklaşan etiketler rapor ekranında öncelikli olarak öne çıkarılır.',
                            'Aynı bina profilinden Durum Tespit Raporu (DTR) ve kurtarma formu kayıtları dijital olarak oluşturulabilir. Üstelik sarı veya kırmızı etikette gereken parça değişimleri için ProAsLift içinden dakikalar içinde PDF teklif hazırlanıp bina yöneticisine tek tıkla onay bağlantısı gönderilebilir. Böylece muayene tespitinden teklif onayına, saha müdahalesinden takip kontrolüne kadar tüm zincir tek sistemde izlenir.',
                        ],
                    ],
                    [
                        'heading' => 'Sonuç: Süreleri Şansa Bırakmayın',
                        'paragraphs' => [
                            'Periyodik kontrol ve etiket takibi, asansör bakım firmalarının hem yasal sorumluluklarını eksiksiz yerine getirmesi hem de bina yönetimleri nezdinde güvenilir bir iş ortağı olarak konumlanması için temel unsurdur. Kırmızı ve sarı etiket sürelerini akılda tutmaya veya dağınık klasörlerde aramaya çalışmak yerine, tüm bina etiket geçmişini ve resmi belgeleri tek bulut panelinde toplamak operasyonel riskleri en aza indirir.',
                            'Bina yöneticileri açısından da şeffaflık büyük fark yaratır. Hangi tarihte hangi etiket verildiği, hangi uygunsuzlukların giderildiği ve güncel DTR/kurtarma kayıtlarının düzenli tutulması, firmanızın kurumsal güvenilirliğini doğrudan güçlendirir ve uzun vadeli bakım sözleşmelerini korur.',
                            'ProAsLift ile binalarınızın etiket sürelerini, DTR ve kurtarma formlarını, aylık bakımlarını ve teklif süreçlerini nasıl tek ekrandan yönetebileceğinizi görmek için aşağıdaki formdan ücretsiz demo talep edebilirsiniz.',
                        ],
                    ],
                ],
                'faqs' => [
                    ['question' => 'Sarı ve kırmızı etiketli asansörleri sistemde ayrı filtreleyebilir miyiz?', 'answer' => 'Evet. ProAsLift Etiket Takibi ekranında binaları etiket rengine ve durumuna göre listeleyebilir, süresi yaklaşan kayıtları öncelikli olarak izleyebilirsiniz.'],
                    ['question' => 'Teknisyenler sahadan etiket kaydı veya DTR girebilir mi?', 'answer' => 'Evet. Saha personeli kendi ekranından ve mobil uygulamadan etiket kaydı oluşturabilir, DTR ve kurtarma formlarını dijital olarak kaydedebilir.'],
                    ['question' => 'Bir binanın önceki yıllara ait etiket geçmişi silinir mi?', 'answer' => 'Hayır. Her bina için oluşturulan tüm etiket kayıtları, tamamlama ve mühürleme durumlarıyla birlikte geçmişe dönük arşivlenir.'],
                    ['question' => 'Etiket eksikleri için bina yöneticisine nasıl hızlı teklif gönderebiliriz?', 'answer' => 'ProAsLift Teklif modülünden ilgili bina için kalem bazlı teklif hazırlayıp PDF indirebilir ve müşterinin tek tıkla tarayıcıdan onaylayabileceği güvenli bağlantıyı paylaşabilirsiniz.'],
                ],
            ],
        ];
    }

    public function findBlogPost(string $slug): ?array
    {
        return $this->blogPosts()[$slug] ?? null;
    }
}
