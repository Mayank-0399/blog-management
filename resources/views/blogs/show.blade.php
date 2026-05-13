@extends('layouts.app')

@section('title', $blog->title . ' — JobYaari')

@section('head')
<style>
    .blog-detail-wrap {
        max-width: 860px;
        margin: 0 auto;
        padding: 3rem 1.5rem;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        color: var(--muted);
        text-decoration: none;
        font-size: 0.875rem;
        margin-bottom: 2rem;
        transition: color 0.2s;
    }
    .back-link:hover { color: var(--accent); }

    .blog-category-badge {
        display: inline-block;
        background: var(--accent);
        color: #fff;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        padding: 0.3rem 0.8rem;
        border-radius: 4px;
        margin-bottom: 1rem;
    }

    .blog-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.8rem, 4vw, 2.8rem);
        font-weight: 900;
        line-height: 1.2;
        color: var(--ink);
        margin-bottom: 1rem;
    }

    .blog-meta {
        display: flex;
        gap: 1.5rem;
        color: var(--muted);
        font-size: 0.875rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }
    .blog-meta i { margin-right: 0.3rem; }

    .blog-hero-img {
        width: 100%;
        max-height: 480px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 2.5rem;
        box-shadow: 0 8px 40px rgba(0,0,0,0.12);
    }

    .blog-content {
        font-size: 1.05rem;
        line-height: 1.85;
        color: #2a2a2a;
    }
    .blog-content p { margin-bottom: 1.4rem; }
    .blog-content h2, .blog-content h3 {
        font-family: 'Playfair Display', serif;
        margin: 2rem 0 0.75rem;
    }

    /* RELATED */
    .related-section { padding: 3rem 1.5rem; background: #fff; }
    .related-section h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        text-align: center;
        margin-bottom: 1.5rem;
    }
    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.25rem;
        max-width: 900px;
        margin: 0 auto;
    }
</style>
@endsection

@section('content')
<div class="blog-detail-wrap">
    <a href="{{ route('blogs.index') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Blogs
    </a>

    <span class="blog-category-badge">{{ $blog->category }}</span>
    <h1 class="blog-title">{{ $blog->title }}</h1>

    <div class="blog-meta">
        <span><i class="far fa-calendar-alt"></i>
            {{ $blog->published_at ? $blog->published_at->format('d M Y') : 'N/A' }}
        </span>
        <span><i class="far fa-folder"></i> {{ $blog->category }}</span>
    </div>

    @if($blog->image)
        <img class="blog-hero-img" src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
    @endif

    <div class="blog-content">
        {!! nl2br(e($blog->content)) !!}
    </div>
</div>

@if($related->count())
<div class="related-section">
    <h3>Related Articles</h3>
    <div class="related-grid">
        @foreach($related as $r)
            @include('blogs._card', ['blog' => $r])
        @endforeach
    </div>
</div>
@endif
@endsection