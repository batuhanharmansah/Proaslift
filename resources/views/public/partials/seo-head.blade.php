@php
    $canonical = $canonical ?? 'https://www.proaslift.com/';
    $ogTitle = $ogTitle ?? $pageTitle ?? 'Asansör Bakım Firmaları İçin Yönetim Yazılımı | ProAsLift';
    $ogDescription = $ogDescription ?? $metaDescription ?? 'ProAsLift asansör bakım programı ile bina, periyodik bakım, arıza, rota, depo, teklif ve cari süreçlerinizi web ve mobilde tek panelden yönetin.';
    $ogType = $ogType ?? 'website';
    $ogImage = $ogImage ?? 'https://www.proaslift.com/og/proaslift.png';
    $adsConfig = config('services.google_ads', []);
    $adsTagId = $adsConfig['tag_id'] ?? 'AW-18543214229';
    $adsLabels = [
        'demo' => (string) ($adsConfig['demo_label'] ?? ''),
        'whatsapp' => (string) ($adsConfig['whatsapp_label'] ?? ''),
        'phone' => (string) ($adsConfig['phone_label'] ?? ''),
    ];
@endphp
<link rel="canonical" href="{{ $canonical }}">
<meta name="description" content="{{ $metaDescription ?? $ogDescription }}">

<!-- Open Graph -->
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="tr_TR">
<meta property="og:site_name" content="ProAsLift">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">

@if (!empty($schemas) && is_array($schemas))
@foreach ($schemas as $schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endforeach
@endif

<!-- Google Ads Tag (sadece herkese açık sayfalarda yüklenir) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $adsTagId }}"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', @json($adsTagId));

    window.PROASLIFT_ADS = {
        tagId: @json($adsTagId),
        labels: @json($adsLabels)
    };

    window.trackConversion = function (name) {
        try {
            var cfg = window.PROASLIFT_ADS || {};
            var label = cfg.labels && cfg.labels[name] ? String(cfg.labels[name]).trim() : '';
            if (!label || typeof window.gtag !== 'function') {
                return;
            }
            window.gtag('event', 'conversion', {
                send_to: cfg.tagId + '/' + label
            });
        } catch (err) {
            // İzleme hatası kullanıcı akışını engellemesin
        }
    };

    document.addEventListener('click', function (event) {
        var link = event.target && event.target.closest ? event.target.closest('a[href]') : null;
        if (!link) return;
        var href = (link.getAttribute('href') || '').trim();
        if (href.indexOf('https://wa.me/') === 0 || href.indexOf('http://wa.me/') === 0) {
            window.trackConversion('whatsapp');
        } else if (href.indexOf('tel:') === 0) {
            window.trackConversion('phone');
        }
    });
</script>
