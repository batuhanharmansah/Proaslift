@php
    $canonical = $seo->canonicalUrl('/blog/' . $post['slug']);
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post['title'],
        'description' => $post['meta_description'],
        'image' => \App\Services\SeoContentService::OG_IMAGE_URL,
        'datePublished' => $post['published_at'],
        'dateModified' => $post['published_at'],
        'inLanguage' => 'tr-TR',
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $canonical,
        ],
        'author' => [
            '@type' => 'Person',
            'name' => $post['author'],
            'url' => 'https://harmansahyazilim.com/hakkimizda',
        ],
        'publisher' => $seo->organizationSchema(),
    ];

    $schemas = [
        $seo->organizationSchema(),
        $articleSchema,
        $seo->breadcrumbSchema([
            ['name' => 'Ana Sayfa', 'path' => '/'],
            ['name' => 'Blog', 'path' => '/blog'],
            ['name' => $post['title'], 'path' => '/blog/' . $post['slug']],
        ]),
        $seo->faqSchema($post['faqs']),
    ];
@endphp

@extends('public.layout', [
    'pageTitle' => $post['meta_title'],
    'ogTitle' => $post['meta_title'],
    'metaDescription' => $post['meta_description'],
    'ogDescription' => $post['meta_description'],
    'ogType' => 'article',
    'canonical' => $canonical,
    'schemas' => $schemas,
])

@section('content')
    <section class="page-hero">
        <div class="container" style="max-width: 900px;">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Ana Sayfa</a>
                <span>/</span>
                <a href="{{ route('public.blog.index') }}">Blog</a>
                <span>/</span>
                <span>{{ $post['category'] }}</span>
            </nav>

            <span class="eyebrow">{{ $post['category'] }} • {{ $post['reading_time'] }}</span>
            <h1>{{ $post['title'] }}</h1>
            <p class="lead">{{ $post['excerpt'] }}</p>
            <div style="font-size: 0.9rem; color: #475569;">
                <strong>Yazar:</strong> {{ $post['author'] }} ({{ $post['author_role'] }}) •
                <time datetime="{{ $post['published_at'] }}">{{ $post['published_display'] }}</time>
            </div>
        </div>
    </section>

    <article class="section">
        <div class="container prose" style="max-width: 900px;">
            @foreach ($post['sections'] as $section)
                <h2 style="margin-top: {{ $loop->first ? '0' : '2.2rem' }};">{{ $section['heading'] }}</h2>
                @foreach ($section['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            @endforeach
        </div>
    </article>

    <section class="section section-muted" id="sss">
        <div class="container" style="max-width: 900px;">
            <h2>Sıkça Sorulan Sorular</h2>
            <div class="faq-list">
                @foreach ($post['faqs'] as $faq)
                    <details class="faq-item">
                        <summary>{{ $faq['question'] }}</summary>
                        <div class="faq-answer">{{ $faq['answer'] }}</div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    @if (!empty($otherPosts))
        <section class="section">
            <div class="container" style="max-width: 900px;">
                <h2>Diğer Rehberler</h2>
                <div class="blog-grid" style="margin-top: 1rem;">
                    @foreach ($otherPosts as $other)
                        <article class="blog-card">
                            <div>
                                <div class="blog-meta">{{ $other['category'] }} • {{ $other['published_display'] }}</div>
                                <h2><a href="{{ route('public.blog.show', $other['slug']) }}">{{ $other['title'] }}</a></h2>
                                <p>{{ $other['excerpt'] }}</p>
                            </div>
                            <a href="{{ route('public.blog.show', $other['slug']) }}" class="btn btn-secondary">Yazıyı Oku</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('public.partials.demo-cta', [
        'ctaTitle' => "ProAsLift'i 15 Dakikalık Canlı Demoda İnceleyin",
        'ctaText' => 'Asansör bakım, arıza, etiket takibi, teklif onayı ve cari süreçlerinizi tek panelden nasıl yönetebileceğinizi birlikte bakalım.',
    ])
@endsection
