<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomAsset;
use Illuminate\Support\Facades\Storage;

class CustomAssetController extends Controller
{
    public function index()
    {
        $customCss = CustomAsset::where('type', 'css')->get();
        $customJs = CustomAsset::where('type', 'js')->get();
        return view('admin.custom-assets.index', compact('customCss', 'customJs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:2048',
        ]);

        // Cek ekstensi manual
        $extension = $request->file->getClientOriginalExtension();
        if (!in_array($extension, ['css', 'js'])) {
            return redirect()->back()->withErrors(['file' => 'File harus berupa CSS atau JS.']);
        }



        $file = $request->file('file');
        $type = $file->getClientOriginalExtension();
        $path = $file->store("custom-assets/{$type}", 'public');

        if (!$path) {
            return redirect()->back()->withErrors(['file' => 'Upload gagal. Silakan coba lagi.']);
        }

        CustomAsset::create([
            'type' => $type,
            'path' => $path,
        ]);

        return redirect()->back()->with('success', ucfirst($type) . ' berhasil diunggah.');
    }


    public function destroy(CustomAsset $customAsset)
    {
        Storage::disk('public')->delete($customAsset->path);
        $customAsset->delete();

        return redirect()->back()->with('success', 'File berhasil dihapus.');
    }
}
