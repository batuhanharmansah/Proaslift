@php
    $canonical = $seo->canonicalUrl('/blog');
    $schemas = [
        $seo->organizationSchema(),
        $seo->breadcrumbSchema([
            ['name' => 'Ana Sayfa', 'path' => '/'],
            ['name' => 'Blog', 'path' => '/blog'],
        ]),
    ];
@endphp

@extends('public.layout', [
    'pageTitle' => 'Asansör Bakım ve Operasyon Rehberleri | ProAsLift Blog',
    'ogTitle' => 'Asansör Bakım ve Operasyon Rehberleri | ProAsLift Blog',
    'metaDescription' => 'Asansör bakım firmaları için periyodik bakım, muayene etiketi takibi, Excel karşılaştırmaları ve dijital operasyon yönetimi rehberleri.',
    'ogDescription' => 'Asansör bakım firmaları için periyodik bakım, muayene etiketi takibi, Excel karşılaştırmaları ve dijital operasyon yönetimi rehberleri.',
    'canonical' => $canonical,
    'schemas' => $schemas,
])

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Ana Sayfa</a>
                <span>/</span>
                <span>Blog</span>
            </nav>

            <span class="eyebrow">ProAsLift Blog & Rehberler</span>
            <h1>Asansör Bakım Firmaları İçin Operasyon ve Mevzuat Rehberleri</h1>
            <p class="lead">Saha verimliliği, aylık bakım düzeni, periyodik kontrol etiket takibi ve dijitalleşme üzerine pratik içerikler.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="blog-grid">
                @foreach ($posts as $post)
                    <article class="blog-card">
                        <div>
                            <div class="blog-meta">{{ $post['category'] }} • {{ $post['published_display'] }} • {{ $post['reading_time'] }}</div>
                            <h2>
                                <a href="{{ route('public.blog.show', $post['slug']) }}">{{ $post['title'] }}</a>
                            </h2>
                            <p>{{ $post['excerpt'] }}</p>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem;">
                            <span style="font-size: 0.85rem; color: #64748b;">Yazar: {{ $post['author'] }}</span>
                            <a href="{{ route('public.blog.show', $post['slug']) }}" class="btn btn-primary">Yazıyı Oku</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <h2>ProAsLift Modüllerini İnceleyin</h2>
            <div class="module-links-grid">
                @foreach ($modules as $mod)
                    <a href="{{ route('public.modules.show', $mod['slug']) }}" class="module-link-card">
                        <strong>{{ $mod['short_title'] }}</strong>
                        <span>{{ $mod['h1'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @include('public.partials.demo-cta')
@endsection
