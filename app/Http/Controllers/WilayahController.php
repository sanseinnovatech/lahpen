<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KabupatenKota;
use App\Models\Kecamatan;
use App\Models\DesaKelurahan;

class WilayahController extends Controller
{
    public function index()
    {
        $kabupatenKota = KabupatenKota::with('kecamatan.desaKelurahan')->paginate(5);
        return view('wilayah.index', compact('kabupatenKota'));
    }


    public function storeKabupaten(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        KabupatenKota::create($request->only('name'));

        return redirect()->back()->with('success', 'Kabupaten/Kota berhasil ditambahkan.');
    }

    public function storeKecamatan(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'kabupaten_kota_id' => 'required|exists:kabupaten_kota,id',
        ]);

        Kecamatan::create($request->only('name', 'kabupaten_kota_id'));

        return redirect()->back()->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    public function storeDesa(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'kecamatan_id' => 'required|exists:kecamatan,id',
        ]);

        DesaKelurahan::create($request->only('name', 'kecamatan_id'));

        return redirect()->back()->with('success', 'Desa/Kelurahan berhasil ditambahkan.');
    }

    public function update(Request $request, $type, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);

        if ($type == 'kabupaten') {
            $item = KabupatenKota::findOrFail($id);
        } elseif ($type == 'kecamatan') {
            $item = Kecamatan::findOrFail($id);
        } elseif ($type == 'desa') {
            $item = DesaKelurahan::findOrFail($id);
        } else {
            return redirect()->back()->with('error', 'Invalid type');
        }

        $item->update($request->only('name'));

        return redirect()->back()->with('success', ucfirst($type) . ' berhasil diperbarui.');
    }

    public function destroy($type, $id)
    {
        if ($type == 'kabupaten') {
            KabupatenKota::destroy($id);
        } elseif ($type == 'kecamatan') {
            Kecamatan::destroy($id);
        } elseif ($type == 'desa') {
            DesaKelurahan::destroy($id);
        }

        return redirect()->back()->with('success', ucfirst($type) . ' berhasil dihapus.');
    }
}
