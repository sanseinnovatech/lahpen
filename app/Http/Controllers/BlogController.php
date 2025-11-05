<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use App\Models\GeneralSetting; // Import the correct GeneralSetting model
use Illuminate\Support\Facades\Storage; // Import Storage for file handling
use App\Models\Pemberitahuan;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $blog = null; // Pass null for creating a new blog
        return view('blogs.form', compact('blog'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
            'kategori' => 'required|string|max:100',
            'is_published' => 'required|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->except(['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        Blog::create($data);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
            'kategori' => 'required|string|max:100',
            'is_published' => 'required|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->except(['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            if ($blog->thumbnail_path) {
                Storage::disk('public')->delete($blog->thumbnail_path);
            }

            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $blog->update($data);

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
    }


    /**
     * Display the specified resource.
     */

     public function show($slug)
{
    $berita = Blog::where('slug', $slug)->firstOrFail();

    $generalSettings = GeneralSetting::first();
    $notifications = Pemberitahuan::latest()->take(4)->get();
    $blogs = Blog::latest()->take(4)->get();
    $tags = ['Technology', 'Business', 'Innovation']; // Example tags, update dynamically if needed.

    return view('frontend.berita', [
        'blogs' => $blogs,
        'berita' => $berita,
        'generalSettings' => $generalSettings,
        'title' => $berita->judul, // Pass the title dynamically
        'notifications' => $notifications,
        'tags' => $tags,
    ]);
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        return view('blogs.form', compact('blog'));
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully.');
    }
    public function showDetail($slug)
{
    $blog = Blog::where('slug', $slug)->firstOrFail();

    return view('frontend.blog-detail', compact('blog'));
}

}
