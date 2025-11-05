<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    /**
     * Display a listing of the promos.
     */
    public function index()
    {
        $promos = Promo::latest()->paginate(10); // Returns a pagination object
        return view('promo.index', compact('promos'));
    }


public function show($id)
{
    $diskon = Promo::findOrFail($id);

    return view('frontend.promo', compact('diskon'));
}
    /**
     * Show the form for creating a new promo.
     */
    public function create()
    {
        $promo = null; // Pass null to form
        return view('promo.form', compact('promo'));
    }

    /**
     * Store a newly created promo in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'mulai' => 'required|date',
            'berakhir' => 'required|date|after_or_equal:mulai',
        ]);

        Promo::create($request->all());

        return redirect()->route('promo.index')->with('success', 'Promo created successfully.');
    }

    /**
     * Show the form for editing the specified promo.
     */
    public function edit(Promo $promo)
    {
        return view('promo.form', compact('promo'));
    }

    /**
     * Update the specified promo in storage.
     */
    public function update(Request $request, Promo $promo)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'mulai' => 'required|date',
            'berakhir' => 'required|date|after_or_equal:mulai',
        ]);

        $promo->update($request->all());

        return redirect()->route('promo.index')->with('success', 'Promo updated successfully.');
    }

    /**
     * Remove the specified promo from storage.
     */
    public function destroy(Promo $promo)
    {
        $promo->delete();
        return redirect()->route('promo.index')->with('success', 'Promo deleted successfully.');
    }
}
