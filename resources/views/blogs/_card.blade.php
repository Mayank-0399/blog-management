<div class="blog-card">
    @if($blog->image)
        <img class="card-img" src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
    @else
        <div class="card-img-placeholder"><i class="fas fa-newspaper"></i></div>
    @endif
    <div class="card-body">
        <span class="card-category">{{ $blog->category }}</span>
        <h2 class="card-title">{{ $blog->title }}</h2>
        <p class="card-desc">{{ $blog->short_description }}</p>
        <div class="card-footer-row">
            <span class="card-date">
                <i class="far fa-calendar-alt"></i>
                {{ $blog->published_at ? $blog->published_at->format('d M Y') : '' }}
            </span>
            <a href="{{ route('blogs.show', $blog->id) }}" class="btn-read">
                Read <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>