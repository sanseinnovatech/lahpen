<?php
namespace App\Http\Controllers;

use App\Models\Pemberitahuan;
use Illuminate\Http\Request;
use App\Models\GeneralSetting; // Import the correct GeneralSetting model
use App\Models\Blog;

class PemberitahuanController extends Controller
{
    public function index()
    {
        $pemberitahuan = Pemberitahuan::latest()->paginate(10);
        return view('pemberitahuan.index', compact('pemberitahuan'));
    }

    public function create()
    {
        $title = 'Create Pemberitahuan'; // Judul yang akan ditampilkan
        return view('pemberitahuan.form', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
            'status' => 'required|in:Draft,Published',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except(['_token']);

    // Handle file upload
    if ($request->hasFile('thumbnail')) {
        $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
    }

    Pemberitahuan::create($data);

    return redirect()->route('pemberitahuan.index')->with('success', 'Pemberitahuan berhasil dibuat.');
    }


    public function edit(Pemberitahuan $pemberitahuan)
    {
        $title = 'Edit Pemberitahuan'; // Judul yang akan ditampilkan
        return view('pemberitahuan.form', compact('pemberitahuan', 'title'));
    }

    public function update(Request $request, Pemberitahuan $pemberitahuan)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'konten' => 'required',
        'status' => 'required|in:Draft,Published',
        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $data = $request->except(['_token', '_method']);

    // Handle file upload
    if ($request->hasFile('thumbnail')) {
        // Delete the old thumbnail if exists
        if ($pemberitahuan->thumbnail) {
            \Storage::disk('public')->delete($pemberitahuan->thumbnail);
        }

        $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
    }

    $pemberitahuan->update($data);

    return redirect()->route('pemberitahuan.index')->with('success', 'Pemberitahuan berhasil diupdate.');
}

    public function show($id)
    {
        $notification = Pemberitahuan::findOrFail($id);


        $generalSettings = GeneralSetting::first();
        $notifications = Pemberitahuan::latest()->take(4)->get();
        $blogs = Blog::latest()->take(4)->get();
        return view('frontend.pemberitahuan', [
            'blogs' => $blogs,
            'generalSettings' => $generalSettings,
            'notifications' => $notifications,
            'notification' => $notification,
        ]);
    }

    public function destroy(Pemberitahuan $pemberitahuan)
    {
        $pemberitahuan->delete();
        return redirect()->route('pemberitahuan.index')->with('success', 'Pemberitahuan berhasil dihapus.');
    }


}
