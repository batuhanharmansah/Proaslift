<?php

namespace App\Http\Controllers;

use App\Services\SeoContentService;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicSeoController extends Controller
{
    public function __construct(
        private readonly SeoContentService $seo
    ) {
    }

    public function sitemap(): Response
    {
        $urls = [
            [
                'loc' => $this->seo->canonicalUrl('/'),
                'lastmod' => SeoContentService::LASTMOD,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => $this->seo->canonicalUrl('/blog'),
                'lastmod' => SeoContentService::LASTMOD,
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
        ];

        foreach ($this->seo->modules() as $module) {
            $urls[] = [
                'loc' => $this->seo->canonicalUrl('/moduller/' . $module['slug']),
                'lastmod' => $module['lastmod'],
                'changefreq' => 'monthly',
                'priority' => '0.9',
            ];
        }

        foreach ($this->seo->blogPosts() as $post) {
            $urls[] = [
                'loc' => $this->seo->canonicalUrl('/blog/' . $post['slug']),
                'lastmod' => $post['published_at'],
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            $xml .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        $path = public_path('robots.txt');
        $content = is_file($path)
            ? (string) file_get_contents($path)
            : "User-agent: *\nDisallow: /login\nDisallow: /dashboard\n\nSitemap: https://www.proaslift.com/sitemap.xml\n";

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function llms(): Response
    {
        $base = SeoContentService::CANONICAL_BASE;
        $lines = [
            '# ProAsLift',
            '',
            '> ProAsLift, asansör bakım ve montaj/servis firmaları için geliştirilmiş bulut tabanlı operasyon yönetim yazılımıdır (Web, iOS, Android). Binalar, aylık periyodik bakım, arıza takibi, QR ve muayene etiketi takibi, dijital DTR/kurtarma formu, online müşteri teklif onayı, akıllı rota planlama, depo/stok ve cari-tahsilat süreçlerini tek panelde birleştirir. Harmanşah Yazılım ürünüdür.',
            '',
            '- Web sitesi: ' . $base . '/',
            '- Geliştirici firma: Harmanşah Yazılım (https://harmansahyazilim.com)',
            '- Adres: Sarıköprü Mah. Ömer Halisdemir Küme Evler, Teknopark No:31 İç Kapı B33, Merkez/Niğde 51300, Türkiye',
            '- Telefon ve WhatsApp: +90 544 894 68 94 (' . SeoContentService::PHONE_DISPLAY . ')',
            '- E-posta: info@harmansahyazilim.com',
            '- Platformlar: Web Panel, iOS (' . SeoContentService::APP_STORE_URL . '), Android (' . SeoContentService::PLAY_STORE_URL . ')',
            '- Demo talebi: ' . SeoContentService::WHATSAPP_URL . ' veya ' . $base . '/#demo-form',
            '',
            '## Modüller',
            '',
        ];

        foreach ($this->seo->modules() as $module) {
            $lines[] = '- [' . $module['h1'] . '](' . $this->seo->canonicalUrl('/moduller/' . $module['slug']) . '): ' . $module['meta_description'];
        }

        $lines[] = '';
        $lines[] = '## Rehberler ve Blog';
        $lines[] = '';

        foreach ($this->seo->blogPosts() as $post) {
            $lines[] = '- [' . $post['title'] . '](' . $this->seo->canonicalUrl('/blog/' . $post['slug']) . '): ' . $post['excerpt'];
        }

        $lines[] = '';
        $lines[] = '## Diğer Bağlantılar';
        $lines[] = '';
        $lines[] = '- [Tüm modüller ve rehberlerin düz metni](' . $base . '/llms-full.txt)';
        $lines[] = '- [Blog](' . $base . '/blog)';
        $lines[] = '- [Site haritası](' . $base . '/sitemap.xml)';
        $lines[] = '- [Harmanşah Yazılım](' . 'https://harmansahyazilim.com)';
        $lines[] = '- [Harmanşah Voice](' . 'https://voice.harmansahyazilim.com)';
        $lines[] = '';

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function llmsFull(): Response
    {
        $base = SeoContentService::CANONICAL_BASE;
        $lines = [
            '# ProAsLift — Tam Ürün ve Dokümantasyon Özeti',
            '',
            'ProAsLift, Türkiye\'deki asansör bakım, servis ve montaj firmaları için Harmanşah Yazılım tarafından geliştirilen bulut tabanlı operasyon yönetim yazılımıdır.',
            '',
            '## Kimin İçin?',
            '- Asansör bakım ve servis firmaları (firma sahipleri / yöneticiler)',
            '- Saha teknisyenleri (iOS & Android mobil uygulama + sade personel paneli)',
            '- Bina yöneticileri (şeffaf müşteri portalı, SMS bakım onay bağlantısı ve online teklif onay linki)',
            '',
            '## Firma ve İletişim Bilgileri',
            '- Marka: ProAsLift (' . $base . '/)',
            '- Geliştirici: Harmanşah Yazılım (https://harmansahyazilim.com)',
            '- Kurucu: Batuhan Harmanşah',
            '- Adres: Sarıköprü Mah. Ömer Halisdemir Küme Evler, Teknopark No:31 İç Kapı B33, Merkez/Niğde 51300, Türkiye',
            '- Telefon / WhatsApp: +90 544 894 68 94 (' . SeoContentService::PHONE_DISPLAY . ')',
            '- E-posta: info@harmansahyazilim.com',
            '- Diğer ürün: Harmanşah Voice (https://voice.harmansahyazilim.com)',
            '- App Store (iOS): ' . SeoContentService::APP_STORE_URL,
            '- Google Play (Android): ' . SeoContentService::PLAY_STORE_URL,
            '- Demo Talebi: Ücretsiz 15 dakikalık canlı demo için 0544 894 68 94 numarasından arayabilir, WhatsApp üzerinden yazabilir (' . SeoContentService::WHATSAPP_URL . ') veya ' . $base . '/#demo-form üzerinden talep bırakabilirsiniz.',
            '',
            '## Modüller',
            '',
        ];

        foreach ($this->seo->modules() as $module) {
            $lines[] = '### ' . $module['h1'];
            $lines[] = 'URL: ' . $this->seo->canonicalUrl('/moduller/' . $module['slug']);
            $lines[] = $module['lead'];
            $lines[] = '';
            foreach ($module['problem'] as $p) {
                $lines[] = $p;
            }
            $lines[] = '';
            foreach ($module['solution'] as $p) {
                $lines[] = $p;
            }
            $lines[] = '';
            $lines[] = 'Adım adım kullanım:';
            foreach ($module['steps'] as $step) {
                $lines[] = '- ' . $step['title'] . ': ' . $step['body'];
            }
            $lines[] = '';
            $lines[] = 'Mobil uygulama: ' . implode(' ', $module['mobile']);
            $lines[] = '';
        }

        $lines[] = '## Sıkça Sorulan Sorular (Genel)';
        $lines[] = '';
        foreach ($this->seo->homepageFaqs() as $faq) {
            $lines[] = 'S: ' . $faq['question'];
            $lines[] = 'C: ' . $faq['answer'];
            $lines[] = '';
        }

        $lines[] = '## Blog Yazıları';
        $lines[] = '';
        foreach ($this->seo->blogPosts() as $post) {
            $lines[] = '### ' . $post['title'];
            $lines[] = 'URL: ' . $this->seo->canonicalUrl('/blog/' . $post['slug']);
            $lines[] = 'Yazar: ' . $post['author'] . ' (' . $post['published_at'] . ')';
            $lines[] = $post['excerpt'];
            $lines[] = '';
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function ogImage(): BinaryFileResponse
    {
        $path = public_path('og/proaslift.png');
        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
