@extends('layouts.app')
@section('title', 'Create Blog — Admin')

@section('head')
<style>
    .form-wrap { max-width: 800px; margin: 3rem auto; padding: 0 1.5rem; }
    .form-card { background: #fff; border-radius: 12px; box-shadow: var(--shadow); padding: 2.5rem; }
    .form-card h2 { font-family: 'Playfair Display', serif; font-size: 1.6rem; margin-bottom: 2rem; }
    .form-card h2 span { color: var(--accent); }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label { display: block; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 0.45rem; color: var(--ink); }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem;
        outline: none;
        transition: border-color 0.2s;
        background: var(--cream);
        color: var(--ink);
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus { border-color: var(--accent); background: #fff; }
    .form-group textarea { resize: vertical; min-height: 160px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-actions { display: flex; gap: 1rem; margin-top: 0.5rem; flex-wrap: wrap; }
    .btn-submit {
        padding: 0.75rem 2rem;
        background: var(--accent);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .btn-submit:hover { background: #a50d26; }
    .btn-back {
        padding: 0.75rem 2rem;
        background: transparent;
        color: var(--ink);
        border: 1.5px solid var(--border);
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .btn-back:hover { border-color: var(--ink); }
    .field-error { color: var(--accent); font-size: 0.8rem; margin-top: 0.3rem; display: block; }
    @media (max-width: 600px) { .form-row { grid-template-columns: 1fr; } }
</style>
@endsection

@section('content')
<div class="form-wrap">
    <div class="form-card">
        <h2>Create <span>New Blog</span></h2>

        <form method="POST" action="{{ route('admin.blogs.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter blog title..." required>
                @error('title') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Short Description *</label>
                <textarea name="short_description" rows="3" placeholder="Brief summary shown on card...">{{ old('short_description') }}</textarea>
                @error('short_description') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Full Content *</label>
                <textarea name="content" rows="10" placeholder="Full blog content...">{{ old('content') }}</textarea>
                @error('content') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">— Select —</option>
                        <option value="Admit Card" {{ old('category') === 'Admit Card' ? 'selected' : '' }}>Admit Card</option>
                        <option value="Result" {{ old('category') === 'Result' ? 'selected' : '' }}>Result</option>
                        <option value="Job Notification" {{ old('category') === 'Job Notification' ? 'selected' : '' }}>Job Notification</option>
                        <option value="Answer Key" {{ old('category') === 'Answer Key' ? 'selected' : '' }}>Answer Key</option>
                        <option value="Syllabus" {{ old('category') === 'Syllabus' ? 'selected' : '' }}>Syllabus</option>
                        <option value="Career Tips" {{ old('category') === 'Career Tips' ? 'selected' : '' }}>Career Tips</option>
                    </select>
                    @error('category') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Publish Date *</label>
                    <input type="date" name="published_at" value="{{ old('published_at', date('Y-m-d')) }}" required>
                    @error('published_at') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Featured Image</label>
                <input type="file" name="image" accept="image/*">
                @error('image') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Publish Blog</button>
                <a href="{{ route('admin.dashboard') }}" class="btn-back"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection