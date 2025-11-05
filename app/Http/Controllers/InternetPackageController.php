<?php

namespace App\Http\Controllers;

use App\Models\InternetPackage;
use Illuminate\Http\Request;
use App\Models\GeneralSetting;
use App\Models\Blog;

class InternetPackageController extends Controller
{
    public function index()
    {
        $packages = InternetPackage::paginate(10);
        return view('internet_packages.index', compact('packages'));
    }

    public function create()
    {
        return view('internet_packages.form');
    }
    public function show($id)
    {
        $package = InternetPackage::findOrFail($id);

        $generalSettings = GeneralSetting::first();
        $notifications = InternetPackage::latest()->take(4)->get();
        $blogs = Blog::latest()->take(4)->get();

        return view('frontend.internet-package-detail', [
            'blogs' => $blogs,
            'package' => $package,
            'generalSettings' => $generalSettings,
            'notifications' => $notifications,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'speed' => 'nullable|string',
            'validity' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            $data = $request->only(['name', 'price', 'speed', 'validity']);

            // Handle image upload
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('internet_packages', 'public');
            }

            InternetPackage::create($data);

            return redirect()->route('internet_packages.index')->with('success', 'Internet package created successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to create InternetPackage', [
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->withErrors(['error' => 'Failed to create internet package.']);
        }
    }

    public function edit(InternetPackage $internetPackage)
    {
        return view('internet_packages.form', compact('internetPackage'));
    }

    public function update(Request $request, InternetPackage $internetPackage)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'speed' => 'nullable|string',
            'validity' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            $data = $request->only(['name', 'price', 'speed', 'validity']);

            // Handle image upload
            if ($request->hasFile('image')) {
                if ($internetPackage->image) {
                    \Storage::disk('public')->delete($internetPackage->image);
                }

                $data['image'] = $request->file('image')->store('internet_packages', 'public');
            }

            $internetPackage->update($data);

            return redirect()->route('internet_packages.index')->with('success', 'Internet package updated successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to update InternetPackage', [
                'error' => $e->getMessage(),
                'internetPackage' => $internetPackage,
            ]);

            return redirect()->back()->withErrors(['error' => 'Failed to update internet package.']);
        }
    }


    public function destroy(InternetPackage $internetPackage)
    {
        $internetPackage->delete();

        return redirect()->route('internet_packages.index')->with('success', 'Internet package deleted successfully.');
    }

}
