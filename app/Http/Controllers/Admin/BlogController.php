<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.dashboard', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'content'           => 'required',
            'short_description' => 'required|string|max:500',
            'category'          => 'required|string',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'published_at'      => 'required|date',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        Blog::create([
            'title'             => $request->title,
            'content'           => $request->content,
            'short_description' => $request->short_description,
            'category'          => $request->category,
            'image'             => $imagePath,
            'published_at'      => $request->published_at,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Blog created successfully!');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title'             => 'required|string|max:255',
            'content'           => 'required',
            'short_description' => 'required|string|max:500',
            'category'          => 'required|string',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'published_at'      => 'required|date',
        ]);

        $imagePath = $blog->image;
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        $blog->update([
            'title'             => $request->title,
            'content'           => $request->content,
            'short_description' => $request->short_description,
            'category'          => $request->category,
            'image'             => $imagePath,
            'published_at'      => $request->published_at,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Blog updated successfully!');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }
        $blog->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Blog deleted successfully!');
    }
}