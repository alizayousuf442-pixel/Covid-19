<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    // Show blogs for admin (list)
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    // Show blogs for users (frontend)
    public function userIndex()
    {
        $blogs = Blog::latest()->paginate(6);
        return view('user.blog', compact('blogs'));
    }

    // Show create form for admin
    public function create()
    {
        return view('admin.blogs.create');
    }

    // Store blog from admin form
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'image'   => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'content' => 'required|string',
        ]);

        // Upload image
        $imagePath = $request->file('image')->store('blogs', 'public');

        Blog::create([
            'title'   => $request->title,
            'image'   => $imagePath,
            'content' => $request->content,
            'author'  => 'Admin', // or Auth::user()->name
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog added successfully.');
    }

    // Show edit blog form
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.edit', compact('blog'));
    }

    // Update blog
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'content' => 'required|string',
        ]);

        $blog = Blog::findOrFail($id);

        // Update image only if new file uploaded
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
            $blog->image = $imagePath;
        }

        $blog->title   = $request->title;
        $blog->content = $request->content;
        $blog->save();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully.');
    }

    // Delete blog
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully.');
    }
}
