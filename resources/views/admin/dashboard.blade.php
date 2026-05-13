@extends('layouts.app')

@section('title', 'Admin Dashboard — JobYaari')

@section('head')
<style>
    .admin-wrap { max-width: 1200px; margin: 0 auto; padding: 2rem 1.5rem; }
    .admin-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .admin-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 900;
    }
    .admin-header h1 span { color: var(--accent); }
    .header-actions { display: flex; gap: 0.75rem; align-items: center; }
    .btn-primary {
        padding: 0.6rem 1.3rem;
        background: var(--accent);
        color: #fff;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .btn-primary:hover { background: #a50d26; }
    .btn-secondary {
        padding: 0.6rem 1.3rem;
        background: transparent;
        color: var(--ink);
        border: 1.5px solid var(--border);
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .btn-secondary:hover { border-color: var(--ink); }
    .btn-danger {
        padding: 0.45rem 0.9rem;
        background: transparent;
        color: #dc3545;
        border: 1.5px solid #dc3545;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-danger:hover { background: #dc3545; color: #fff; }

    /* TABLE */
    .table-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    table { width: 100%; border-collapse: collapse; }
    th {
        background: var(--ink);
        color: rgba(255,255,255,0.85);
        padding: 0.85rem 1rem;
        text-align: left;
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }
    td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--border);
        font-size: 0.875rem;
        vertical-align: middle;
    }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #fafafa; }
    .td-img {
        width: 60px; height: 44px;
        object-fit: cover;
        border-radius: 6px;
    }
    .badge {
        display: inline-block;
        padding: 0.2rem 0.6rem;
        border-radius: 4px;
        font-size: 0.72rem;
        font-weight: 600;
        background: #fff0f3;
        color: var(--accent);
        border: 1px solid #ffd6de;
    }
    .td-actions { display: flex; gap: 0.5rem; align-items: center; }

    /* STATS */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }
    .stat-card {
        background: #fff;
        border-radius: 10px;
        padding: 1.25rem;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .stat-icon {
        width: 44px; height: 44px;
        background: #fff0f3;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent);
        font-size: 1.1rem;
    }
    .stat-info p { font-size: 0.78rem; color: var(--muted); }
    .stat-info strong { font-size: 1.4rem; font-weight: 700; }

    /* PAGINATION */
    .pag-wrap { padding: 1rem; display: flex; justify-content: center; }

    @media (max-width: 768px) {
        table { display: block; overflow-x: auto; }
    }
</style>
@endsection

@section('content')
<div class="admin-wrap">
    <div class="admin-header">
        <h1>Admin <span>Dashboard</span></h1>
        <div class="header-actions">
            <a href="{{ route('admin.blogs.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i> New Blog
            </a>
            <form method="POST" action="{{ route('admin.logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="btn-secondary">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
            <div class="stat-info">
                <p>Total Blogs</p>
                <strong>{{ $blogs->total() }}</strong>
            </div>
        </div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $blog)
                <tr>
                    <td>{{ $blog->id }}</td>
                    <td>
                        @if($blog->image)
                            <img src="{{ asset('storage/' . $blog->image) }}" class="td-img" alt="">
                        @else
                            <div style="width:60px;height:44px;background:var(--border);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:0.8rem;"><i class="fas fa-image"></i></div>
                        @endif
                    </td>
                    <td><strong>{{ Str::limit($blog->title, 50) }}</strong></td>
                    <td><span class="badge">{{ $blog->category }}</span></td>
                    <td>{{ $blog->published_at ? $blog->published_at->format('d M Y') : '—' }}</td>
                    <td>
                        <div class="td-actions">
                            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn-secondary" style="padding:0.4rem 0.85rem;font-size:0.8rem">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('admin.blogs.destroy', $blog->id) }}" onsubmit="return confirm('Delete this blog?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:2rem;">No blogs yet. <a href="{{ route('admin.blogs.create') }}" style="color:var(--accent)">Create one!</a></td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pag-wrap">{{ $blogs->links() }}</div>
    </div>
</div>
@endsection