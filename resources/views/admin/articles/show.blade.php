@extends('admin.layouts.app')

@section('title', 'Detail Artikel')

@section('content')
@php
    $catLabels = [
        'news' => 'Artikel & Berita',
        'role' => 'Panduan Role MLBB',
        'sponsor' => 'Sponsor & Partner Event',
    ];
@endphp
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Detail Konten</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-warning mr-1">
                    <i class="feather-edit mr-1"></i> Edit
                </a>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                    <div>
                        <span class="badge badge-primary mr-1">{{ $catLabels[$article->category ?? 'news'] ?? 'Artikel' }}</span>
                        <span class="badge badge-{{ $article->is_published ? 'success' : 'secondary' }}">
                            {{ $article->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                    <small class="text-muted">
                        Penulis: <strong>{{ $article->author->name ?? '-' }}</strong> |
                        Publikasi: {{ $article->published_at ? $article->published_at->format('d M Y H:i') : '-' }}
                    </small>
                </div>

                <h3 class="mb-2">{{ $article->title }}</h3>
                <p class="text-muted small mb-3">Slug: <code>{{ $article->slug }}</code></p>

                @if ($article->badge_label || $article->cta_text || $article->external_url)
                    <div class="bg-light border rounded p-3 mb-3">
                        @if ($article->badge_label)
                            <div><strong>Badge / Sub-label:</strong> {{ $article->badge_label }}</div>
                        @endif
                        @if ($article->cta_text)
                            <div><strong>Teks Ringkas / CTA:</strong> {{ $article->cta_text }}</div>
                        @endif
                        @if ($article->external_url)
                            <div>
                                <strong>Tautan Kunjungi:</strong>
                                <a href="{{ $article->external_url }}" target="_blank" rel="noopener noreferrer">{{ $article->external_url }}</a>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($article->thumbnail)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="img-fluid rounded" style="max-height: 320px;">
                    </div>
                @endif

                <div class="border-top pt-3">
                    {!! nl2br(e($article->content)) !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
