<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ?? 'ProAsLift' }}</title>

    @include('public.partials.seo-head', [
        'canonical' => $canonical ?? 'https://www.proaslift.com/',
        'pageTitle' => $pageTitle ?? 'ProAsLift',
        'ogTitle' => $ogTitle ?? $pageTitle ?? 'ProAsLift',
        'metaDescription' => $metaDescription ?? '',
        'ogDescription' => $ogDescription ?? $metaDescription ?? '',
        'ogType' => $ogType ?? 'website',
        'schemas' => $schemas ?? [],
    ])

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.7;
            color: #1e293b;
            background: #ffffff;
        }
        a { color: #2563eb; }
        .container { max-width: 1120px; margin: 0 auto; padding: 0 20px; }

        /* Header */
        .header {
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e5e7eb;
            z-index: 1000;
            padding: 0.95rem 0;
        }
        .nav { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .logo {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 1.3rem;
            font-weight: 800;
            color: #0b1a3a;
            text-decoration: none;
        }
        .logo img { width: 34px; height: 34px; object-fit: contain; }
        .nav-links { display: flex; gap: 1.6rem; list-style: none; }
        .nav-links a { text-decoration: none; color: #374151; font-weight: 500; font-size: 0.95rem; }
        .nav-links a:hover { color: #2563eb; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.72rem 1.4rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(37, 99, 235, 0.35); }
        .btn-secondary {
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #d1d5db;
        }
        .btn-secondary:hover { background: #f8fafc; border-color: #94a3b8; }
        .btn-large { padding: 0.95rem 1.8rem; font-size: 1rem; }

        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 1.25rem;
        }
        .breadcrumb a { color: #475569; text-decoration: none; }
        .breadcrumb a:hover { color: #2563eb; text-decoration: underline; }

        /* Page Hero */
        .page-hero {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 3.5rem 0 3rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .eyebrow {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #1d4ed8;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 0.32rem 0.8rem;
            border-radius: 999px;
            margin-bottom: 1rem;
        }
        .page-hero h1 {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1.2;
            color: #0f172a;
            margin-bottom: 1rem;
        }
        .page-hero .lead {
            font-size: 1.125rem;
            color: #475569;
            max-width: 760px;
            margin-bottom: 1.5rem;
        }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 0.85rem; }

        /* Content Sections */
        .section { padding: 3.5rem 0; }
        .section-muted { background: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }
        .section h2 { font-size: 1.75rem; font-weight: 700; color: #0f172a; margin-bottom: 1rem; }
        .prose p { color: #334155; font-size: 1.03rem; margin-bottom: 1.1rem; }

        .mockup-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 1.25rem;
            margin-top: 1.5rem;
        }
        .mockup-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.85rem;
            padding: 1.35rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }
        .mockup-box h3 { font-size: 1rem; font-weight: 700; color: #0f172a; margin-bottom: 0.45rem; }
        .mockup-box p { font-size: 0.92rem; color: #475569; margin: 0; }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
            margin-top: 1.25rem;
        }
        .step-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #2563eb;
            border-radius: 0.75rem;
            padding: 1.35rem;
        }
        .step-card h3 { font-size: 1.02rem; font-weight: 700; color: #0f172a; margin-bottom: 0.45rem; }
        .step-card p { font-size: 0.94rem; color: #475569; margin: 0; }

        /* FAQ */
        .faq-list { max-width: 820px; display: flex; flex-direction: column; gap: 0.85rem; margin-top: 1.25rem; }
        .faq-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 1.1rem 1.3rem;
        }
        .faq-item summary { font-weight: 600; color: #0f172a; cursor: pointer; list-style: none; }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-answer { margin-top: 0.7rem; color: #475569; font-size: 0.96rem; }

        /* Module Chips */
        .module-links-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            margin-top: 1.25rem;
        }
        .module-link-card {
            display: block;
            text-decoration: none;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 1.15rem;
            transition: border-color 0.2s, transform 0.2s;
        }
        .module-link-card:hover { border-color: #2563eb; transform: translateY(-2px); }
        .module-link-card strong { display: block; color: #0f172a; margin-bottom: 0.3rem; }
        .module-link-card span { font-size: 0.88rem; color: #64748b; }

        /* CTA Form */
        .cta { background: linear-gradient(135deg, #1e3a8a, #2563eb); color: #ffffff; }
        .cta-inner { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 2.5rem; align-items: center; }
        .cta h2 { color: #ffffff; font-size: 2rem; }
        .cta p { color: #dbeafe; font-size: 1.05rem; }
        .lead-form {
            background: #ffffff;
            color: #0f172a;
            border-radius: 1rem;
            padding: 1.75rem;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
        }
        .lead-form h3 { font-size: 1.2rem; margin-bottom: 1rem; }
        .lead-form .field { margin-bottom: 0.9rem; }
        .lead-form label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.3rem; color: #334155; }
        .lead-form input, .lead-form select {
            width: 100%;
            padding: 0.7rem 0.85rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            font-family: inherit;
        }
        .lead-form button { width: 100%; margin-top: 0.5rem; }

        /* Blog cards */
        .blog-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; }
        .blog-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.65rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }
        .blog-meta { font-size: 0.83rem; color: #64748b; margin-bottom: 0.65rem; }
        .blog-card h2 { font-size: 1.3rem; line-height: 1.35; margin-bottom: 0.75rem; }
        .blog-card h2 a { color: #0f172a; text-decoration: none; }
        .blog-card h2 a:hover { color: #2563eb; }
        .blog-card p { color: #475569; font-size: 0.95rem; margin-bottom: 1.25rem; }

        /* Footer */
        .footer { background: #0f172a; color: #cbd5e1; padding: 3.5rem 0 1.75rem; }
        .footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 2rem; margin-bottom: 2rem; }
        .footer h3 { color: #ffffff; font-size: 1rem; margin-bottom: 0.85rem; }
        .footer ul { list-style: none; }
        .footer li { margin-bottom: 0.45rem; font-size: 0.9rem; }
        .footer a { color: #94a3b8; text-decoration: none; }
        .footer a:hover { color: #ffffff; }
        .footer-bottom {
            border-top: 1px solid #1e293b;
            padding-top: 1.25rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 0.75rem;
            font-size: 0.88rem;
            color: #94a3b8;
        }
        .footer-bottom a { color: #93c5fd; text-decoration: underline; }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .page-hero h1 { font-size: 1.9rem; }
            .cta-inner { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav" aria-label="Ana menü">
                @php
                    $brandLogo = asset('brand/proaslift-logo.png');
                    $brandLogoFallback = asset('public/brand/proaslift-logo.png');
                @endphp
                <a href="{{ url('/') }}" class="logo">
                    <img src="{{ $brandLogo }}" onerror="this.onerror=null;this.src='{{ $brandLogoFallback }}';" alt="ProAsLift">
                    ProAsLift
                </a>
                <ul class="nav-links">
                    <li><a href="{{ url('/') }}#modules">Modüller</a></li>
                    <li><a href="{{ route('public.blog.index') }}">Blog</a></li>
                    <li><a href="{{ url('/') }}#sss">SSS</a></li>
                    <li><a href="#demo-form">Ücretsiz Demo</a></li>
                </ul>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Panel</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-secondary">Giriş Yap</a>
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h3>ProAsLift</h3>
                    <p style="font-size: 0.9rem; color: #94a3b8; margin-bottom: 0.75rem;">
                        Asansör bakım ve servis firmaları için web, iOS ve Android operasyon yönetim yazılımı.
                    </p>
                    <p style="font-size: 0.88rem; color: #cbd5e1;">
                        ProAsLift bir <a href="https://harmansahyazilim.com" target="_blank" rel="noopener" style="color: #93c5fd;"><strong>Harmanşah Yazılım</strong></a> ürünüdür.<br>
                        Diğer ürünümüz: <a href="https://voice.harmansahyazilim.com" target="_blank" rel="noopener" style="color: #93c5fd;">Harmanşah Voice</a>
                    </p>
                </div>

                <div>
                    <h3>Modüller</h3>
                    <ul>
                        <li><a href="{{ route('public.modules.show', 'bakim-takibi') }}">Bakım Takibi</a></li>
                        <li><a href="{{ route('public.modules.show', 'ariza-takibi') }}">Arıza Takibi</a></li>
                        <li><a href="{{ route('public.modules.show', 'qr-etiket-takibi') }}">QR & Etiket Takibi</a></li>
                        <li><a href="{{ route('public.modules.show', 'teklif-onayi') }}">Teklif Onayı</a></li>
                        <li><a href="{{ route('public.modules.show', 'cari-tahsilat') }}">Cari & Tahsilat</a></li>
                        <li><a href="{{ route('public.modules.show', 'rota-planlama') }}">Rota Planlama</a></li>
                        <li><a href="{{ route('public.modules.show', 'depo') }}">Depo & Stok</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Kaynaklar</h3>
                    <ul>
                        <li><a href="{{ url('/') }}">Ana Sayfa</a></li>
                        <li><a href="{{ route('public.blog.index') }}">Blog & Rehberler</a></li>
                        <li><a href="https://apps.apple.com/tr/app/proaslift/id6759846797?l=tr" target="_blank" rel="noopener">App Store'da İndir</a></li>
                        <li><a href="https://play.google.com/store/apps/details?id=com.harmansah.asansor&pcampaignid=web_share" target="_blank" rel="noopener">Google Play'de İndir</a></li>
                    </ul>
                </div>

                <div>
                    <h3>İletişim</h3>
                    <ul>
                        <li>📧 <a href="mailto:info@harmansahyazilim.com">info@harmansahyazilim.com</a></li>
                        <li>📞 <a href="tel:+905448946894">0544 894 68 94</a></li>
                        <li>💬 <a href="https://wa.me/905448946894?text=Merhaba%2C%20ProAsLift%20sistemi%20hakk%C4%B1nda%20demo%20talep%20etmek%20istiyorum." target="_blank" rel="noopener">WhatsApp Demo Hattı</a></li>
                        <li>📍 Sarıköprü Mah. Ömer Halisdemir Küme Evler, Teknopark No:31 İç Kapı B33, Merkez/Niğde 51300</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} ProAsLift — Harmanşah Yazılım. Tüm hakları saklıdır.</span>
                <span>
                    <a href="https://harmansahyazilim.com" target="_blank" rel="noopener">Harmanşah Yazılım</a> •
                    <a href="https://voice.harmansahyazilim.com" target="_blank" rel="noopener">Harmanşah Voice</a>
                </span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var leadForm = document.getElementById('lead-form');
            if (!leadForm) return;
            leadForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var company = (document.getElementById('lead-company').value || '').trim();
                var name = (document.getElementById('lead-name').value || '').trim();
                var phone = (document.getElementById('lead-phone').value || '').trim();
                var count = document.getElementById('lead-count').value;

                if (!company || !name || !phone) {
                    return;
                }

                if (typeof window.trackConversion === 'function') {
                    window.trackConversion('demo');
                }

                var message = 'Merhaba, ProAsLift demo talebim var.%0A%0AFirma: ' + encodeURIComponent(company)
                    + '%0AYetkili: ' + encodeURIComponent(name)
                    + '%0ATelefon: ' + encodeURIComponent(phone)
                    + '%0AY%C3%B6netilen%20asans%C3%B6r%20say%C4%B1s%C4%B1: ' + encodeURIComponent(count);

                window.open('https://wa.me/905448946894?text=' + message, '_blank', 'noopener');
            });
        })();
    </script>
</body>
</html>
