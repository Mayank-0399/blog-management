@extends('layouts.app')

@section('title', 'All Blogs — JobYaari')

@section('head')
<style>
    .hero {
        background: var(--ink);
        color: #fff;
        padding: 4rem 2rem 3rem;
        text-align: center;
    }
    .hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 0.5rem;
    }
    .hero h1 em { color: var(--accent); font-style: normal; }
    .hero p { color: rgba(255,255,255,0.6); font-size: 1rem; }

    /* FILTER BAR */
    .filter-bar {
        background: #fff;
        border-bottom: 1px solid var(--border);
        padding: 1rem 2rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
        position: sticky;
        top: 64px;
        z-index: 90;
    }

    .filter-bar input,
    .filter-bar select {
        padding: 0.55rem 1rem;
        border: 1.5px solid var(--border);
        border-radius: 6px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.875rem;
        background: var(--cream);
        color: var(--ink);
        outline: none;
        transition: border-color 0.2s;
    }
    .filter-bar input:focus,
    .filter-bar select:focus { border-color: var(--accent); }
    .filter-bar input[type="text"] { flex: 1; min-width: 200px; }

    .btn-clear {
        padding: 0.55rem 1.2rem;
        background: transparent;
        border: 1.5px solid var(--border);
        border-radius: 6px;
        font-size: 0.875rem;
        cursor: pointer;
        color: var(--muted);
        transition: all 0.2s;
    }
    .btn-clear:hover { border-color: var(--accent); color: var(--accent); }

    /* RESULTS INFO */
    .results-info {
        padding: 1rem 2rem 0;
        font-size: 0.85rem;
        color: var(--muted);
    }

    /* GRID */
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        padding: 1.5rem 2rem 3rem;
        max-width: 1300px;
        margin: 0 auto;
    }

    /* CARD */
    .blog-card {
        background: var(--card-bg);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: transform 0.25s, box-shadow 0.25s;
        display: flex;
        flex-direction: column;
        animation: fadeUp 0.4s ease both;
    }
    .blog-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,0.12); }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .card-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }
    .card-img-placeholder {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: rgba(255,255,255,0.2);
    }

    .card-body { padding: 1.25rem; flex: 1; display: flex; flex-direction: column; }

    .card-category {
        display: inline-block;
        background: #fff0f3;
        color: var(--accent);
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        padding: 0.25rem 0.6rem;
        border-radius: 4px;
        margin-bottom: 0.6rem;
        border: 1px solid #ffd6de;
    }

    .card-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.1rem;
        font-weight: 700;
        line-height: 1.35;
        margin-bottom: 0.5rem;
        color: var(--ink);
    }

    .card-desc {
        font-size: 0.875rem;
        color: var(--muted);
        flex: 1;
        line-height: 1.55;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .card-footer-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: auto;
        padding-top: 0.75rem;
        border-top: 1px solid var(--border);
    }

    .card-date { font-size: 0.78rem; color: var(--muted); }
    .card-date i { margin-right: 0.3rem; }

    .btn-read {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--accent);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.3rem;
        transition: gap 0.2s;
    }
    .btn-read:hover { gap: 0.6rem; }

    /* LOADING */
    .loading-spinner {
        display: none;
        text-align: center;
        padding: 3rem;
        color: var(--muted);
        font-size: 0.9rem;
    }
    .spinner {
        width: 36px; height: 36px;
        border: 3px solid var(--border);
        border-top-color: var(--accent);
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        margin: 0 auto 0.75rem;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* EMPTY STATE */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        display: none;
    }
    .empty-state i { font-size: 3rem; color: var(--border); margin-bottom: 1rem; }
    .empty-state p { color: var(--muted); }

    /* PAGINATION */
    .pagination-wrap {
        display: flex;
        justify-content: center;
        padding: 0 2rem 3rem;
        gap: 0.4rem;
    }
    .pagination-wrap .page-link {
        padding: 0.5rem 0.9rem;
        border: 1.5px solid var(--border);
        border-radius: 6px;
        text-decoration: none;
        color: var(--ink);
        font-size: 0.85rem;
        transition: all 0.2s;
    }
    .pagination-wrap .page-link:hover,
    .pagination-wrap .page-link.active { background: var(--accent); color: #fff; border-color: var(--accent); }

    @media (max-width: 600px) {
        .filter-bar { padding: 0.75rem 1rem; }
        .blog-grid { padding: 1rem; gap: 1rem; }
    }
</style>
@endsection

@section('content')
<div class="hero">
    <h1>Latest <em>Insights</em> &amp; Updates</h1>
    <p>Career tips, exam results, admit cards and more</p>
</div>

<div class="filter-bar">
    <input type="text" id="search-input" placeholder="&#xf002; Search blogs...">
    <select id="category-filter">
        <option value="all">All Categories</option>
        @foreach($categories as $cat)
            <option value="{{ $cat }}">{{ $cat }}</option>
        @endforeach
    </select>
    <input type="date" id="date-filter">
    <button class="btn-clear" id="clear-filters">
        <i class="fas fa-times"></i> Clear
    </button>
</div>

<div class="results-info" id="results-info" style="display:none;"></div>

<div class="loading-spinner" id="loading">
    <div class="spinner"></div>
    <p>Fetching blogs...</p>
</div>

<div class="blog-grid" id="blog-grid">
    @forelse($blogs as $blog)
        @include('blogs._card', ['blog' => $blog])
    @empty
        <p style="color:var(--muted); padding:2rem;">No blogs found.</p>
    @endforelse
</div>

<div class="empty-state" id="empty-state">
    <i class="fas fa-newspaper"></i>
    <p>No blogs match your filters.</p>
</div>

<div class="pagination-wrap" id="pagination-wrap">
    {{ $blogs->links('vendor.pagination.simple') }}
</div>
@endsection

@section('scripts')
<script>
$(function () {
    let debounceTimer;

    function fetchBlogs() {
        const search   = $('#search-input').val().trim();
        const category = $('#category-filter').val();
        const date     = $('#date-filter').val();

        // Only filter if something is set
        const isFiltering = search || (category && category !== 'all') || date;

        if (!isFiltering) {
            location.reload();
            return;
        }

        $('#loading').show();
        $('#blog-grid').hide();
        $('#pagination-wrap').hide();
        $('#empty-state').hide();
        $('#results-info').hide();

        $.ajax({
            url: '{{ route("blogs.filter") }}',
            method: 'GET',
            data: { search, category, date },
            success: function (res) {
                $('#loading').hide();
                $('#blog-grid').empty();

                if (res.blogs.length === 0) {
                    $('#empty-state').show();
                    return;
                }

                $('#results-info').text(res.count + ' blog(s) found').show();
                $('#blog-grid').show();

                res.blogs.forEach(function (blog) {
                    const img = blog.image
                        ? `<img class="card-img" src="/storage/${blog.image}" alt="${blog.title}">`
                        : `<div class="card-img-placeholder"><i class="fas fa-newspaper"></i></div>`;

                    const date = blog.published_at
                        ? new Date(blog.published_at).toLocaleDateString('en-IN', {day:'numeric',month:'short',year:'numeric'})
                        : '';

                    const card = `
                        <div class="blog-card">
                            ${img}
                            <div class="card-body">
                                <span class="card-category">${blog.category}</span>
                                <h2 class="card-title">${blog.title}</h2>
                                <p class="card-desc">${blog.short_description}</p>
                                <div class="card-footer-row">
                                    <span class="card-date"><i class="far fa-calendar-alt"></i>${date}</span>
                                    <a href="/blog/${blog.id}" class="btn-read">Read <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>`;
                    $('#blog-grid').append(card);
                });
            },
            error: function () {
                $('#loading').hide();
                $('#blog-grid').show();
                alert('Something went wrong. Please try again.');
            }
        });
    }

    $('#search-input').on('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchBlogs, 400);
    });

    $('#category-filter, #date-filter').on('change', fetchBlogs);

    $('#clear-filters').on('click', function () {
        $('#search-input').val('');
        $('#category-filter').val('all');
        $('#date-filter').val('');
        location.reload();
    });
});
</script>
@endsection