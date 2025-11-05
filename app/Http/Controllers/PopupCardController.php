<?php

namespace App\Http\Controllers;

use App\Models\PopupCard;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PopupCardController extends Controller
{
    public function index()
    {
        $popupCards = PopupCard::with('promo')->paginate(10);
        return view('popup_cards.index', compact('popupCards'));
    }

    public function create()
    {
        $promos = Promo::all();
        return view('popup_cards.form', ['popupCard' => null, 'promos' => $promos]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'detail' => 'required|string',
            'promo_id' => 'required|exists:promo,id',
        ]);

        $data = $request->only('name', 'detail', 'promo_id');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('popup_cards', 'public');
        }

        PopupCard::create($data);

        return redirect()->route('popup_cards.index')->with('success', 'Popup card created successfully!');
    }

    public function edit(PopupCard $popupCard)
    {
        $promos = Promo::all();
        return view('popup_cards.form', compact('popupCard', 'promos'));
    }

    public function update(Request $request, PopupCard $popupCard)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'detail' => 'required|string',
            'promo_id' => 'required|exists:promo,id',
        ]);

        $data = $request->only('name', 'detail', 'promo_id');

        if ($request->hasFile('image')) {
            if ($popupCard->image_path) {
                Storage::disk('public')->delete($popupCard->image_path);
            }
            $data['image_path'] = $request->file('image')->store('popup_cards', 'public');
        }

        $popupCard->update($data);

        return redirect()->route('popup_cards.index')->with('success', 'Popup card updated successfully!');
    }

    public function destroy(PopupCard $popupCard)
    {
        if ($popupCard->image_path) {
            Storage::disk('public')->delete($popupCard->image_path);
        }

        $popupCard->delete();

        return redirect()->route('popup_cards.index')->with('success', 'Popup card deleted successfully!');
    }
}
