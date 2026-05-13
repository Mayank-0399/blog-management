<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('published_at', 'desc')->paginate(9);
        $categories = Blog::select('category')->distinct()->pluck('category');
        return view('blogs.index', compact('blogs', 'categories'));
    }

    public function show($id)
    {
        $blog = Blog::findOrFail($id);
        $related = Blog::where('category', $blog->category)
            ->where('id', '!=', $id)
            ->limit(3)
            ->get();
        return view('blogs.show', compact('blog', 'related'));
    }

    public function filter(Request $request)
    {
        $query = Blog::query();

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('date')) {
            $query->whereDate('published_at', $request->date);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('short_description', 'like', '%' . $request->search . '%');
            });
        }

        $blogs = $query->orderBy('published_at', 'desc')->get();

        return response()->json([
            'blogs' => $blogs,
            'count' => $blogs->count(),
        ]);
    }
}