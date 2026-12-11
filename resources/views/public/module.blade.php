@php
    $canonical = $seo->canonicalUrl('/moduller/' . $module['slug']);
    $schemas = [
        $seo->organizationSchema(),
        $seo->breadcrumbSchema([
            ['name' => 'Ana Sayfa', 'path' => '/'],
            ['name' => 'Modüller', 'path' => '/#modules'],
            ['name' => $module['short_title'], 'path' => '/moduller/' . $module['slug']],
        ]),
        $seo->faqSchema($module['faqs']),
    ];
@endphp

@extends('public.layout', [
    'pageTitle' => $module['meta_title'],
    'ogTitle' => $module['meta_title'],
    'metaDescription' => $module['meta_description'],
    'ogDescription' => $module['meta_description'],
    'canonical' => $canonical,
    'schemas' => $schemas,
])

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Ana Sayfa</a>
                <span>/</span>
                <a href="{{ url('/') }}#modules">Modüller</a>
                <span>/</span>
                <span>{{ $module['short_title'] }}</span>
            </nav>

            <span class="eyebrow">{{ $module['eyebrow'] }}</span>
            <h1>{{ $module['h1'] }}</h1>
            <p class="lead">{{ $module['lead'] }}</p>

            <div class="hero-actions">
                <a href="#demo-form" class="btn btn-primary btn-large">Ücretsiz Demo Talep Et</a>
                <a href="tel:+905448946894" class="btn btn-secondary btn-large">📞 0544 894 68 94</a>
                <a href="https://wa.me/905448946894?text=Merhaba%2C%20ProAsLift%20{{ rawurlencode($module['short_title']) }}%20mod%C3%BCl%C3%BC%20hakk%C4%B1nda%20demo%20talep%20etmek%20istiyorum." target="_blank" rel="noopener" class="btn btn-secondary btn-large">WhatsApp'tan Sorun</a>
            </div>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <h2>{{ $module['mockup_title'] }}</h2>
            <div class="mockup-grid">
                @foreach ($module['mockup_cards'] as $card)
                    <div class="mockup-box">
                        <h3>{{ $card['title'] }}</h3>
                        <p>{{ $card['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container prose" style="max-width: 900px;">
            <h2>Sahada ve Ofiste Yaşanan Sorun</h2>
            @foreach ($module['problem'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach

            <h2 style="margin-top: 2.25rem;">ProAsLift {{ $module['short_title'] }} Modülü Nasıl Çözer?</h2>
            @foreach ($module['solution'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <h2>Adım Adım Kullanım</h2>
            <div class="steps-grid">
                @foreach ($module['steps'] as $step)
                    <div class="step-card">
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container prose" style="max-width: 900px;">
            <h2>Mobil Uygulamada Nasıl Görünür? (iOS & Android)</h2>
            @foreach ($module['mobile'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
            <div style="margin-top: 1.5rem; display: flex; flex-wrap: wrap; gap: 0.75rem;">
                <a href="{{ \App\Services\SeoContentService::APP_STORE_URL }}" target="_blank" rel="noopener" class="btn btn-secondary">App Store'da İndir</a>
                <a href="{{ \App\Services\SeoContentService::PLAY_STORE_URL }}" target="_blank" rel="noopener" class="btn btn-secondary">Google Play'de İndir</a>
            </div>
        </div>
    </section>

    <section class="section section-muted" id="sss">
        <div class="container">
            <h2>{{ $module['short_title'] }} Hakkında Sıkça Sorulan Sorular</h2>
            <div class="faq-list">
                @foreach ($module['faqs'] as $faq)
                    <details class="faq-item">
                        <summary>{{ $faq['question'] }}</summary>
                        <div class="faq-answer">{{ $faq['answer'] }}</div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>Diğer ProAsLift Modülleri</h2>
            <div class="module-links-grid">
                @foreach ($otherModules as $other)
                    <a href="{{ route('public.modules.show', $other['slug']) }}" class="module-link-card">
                        <strong>{{ $other['short_title'] }}</strong>
                        <span>{{ $other['h1'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @include('public.partials.demo-cta', [
        'ctaTitle' => $module['h1'] . ' İçin Ücretsiz Demo Talep Edin',
        'ctaText' => 'ProAsLift ' . $module['short_title'] . ' modülünün firmanızdaki operasyon akışına nasıl uyarlandığını 15 dakikalık canlı tanıtımda görün.',
    ])
@endsection
