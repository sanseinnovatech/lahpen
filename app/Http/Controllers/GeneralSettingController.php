<?php

namespace App\Http\Controllers;

use App\Models\GeneralSetting;
use Illuminate\Http\Request;

class GeneralSettingController extends Controller
{
    /**
     * Display the general settings.
     */
    public function index()
    {
        $settings = GeneralSetting::first();
        return view('general_settings.index', compact('settings'));
    }

    /**
     * Show the form for editing the settings.
     */
    public function edit()
    {
        $settings = GeneralSetting::first();
        return view('general_settings.form', compact('settings'));
    }

    /**
     * Update or create the settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:500',
            'about' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'tiktok' => 'nullable|url',
            'youtube' => 'nullable|url',
        ]);

        GeneralSetting::updateOrCreate(['id' => 1], $request->all());

        return redirect()->route('general_settings.index')->with('success', 'Settings updated successfully.');
    }

}
