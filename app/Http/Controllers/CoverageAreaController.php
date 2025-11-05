<?php

namespace App\Http\Controllers;

use App\Models\CoverageArea;
use App\Models\DesaKelurahan;
use App\Models\Kecamatan;
use App\Models\KabupatenKota;
use Illuminate\Http\Request;

class CoverageAreaController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');

    $coverageAreas = CoverageArea::when($search, function ($query, $search) {
        $query->where('name', 'like', "%{$search}%")
            ->orWhere('description', 'like', "%{$search}%");
    })->paginate(10); // Gunakan pagination untuk efisiensi

    return view('coverage_areas.index', compact('coverageAreas'));
}


    public function getData(Request $request)
    {
        $query = CoverageArea::query();

        if ($request->input('search.value')) {
            $search = $request->input('search.value');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        return datatables($query)
            ->addIndexColumn()
            ->addColumn('actions', function ($row) {
                return '
                    <a href="' . route('coverage_areas.edit', $row) . '" class="text-blue-500 hover:text-blue-600"><i class="fas fa-edit"></i> Edit</a>
                    <form action="' . route('coverage_areas.destroy', $row) . '" method="POST" style="display:inline;">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="button" class="text-red-500 hover:text-red-600 delete-btn"><i class="fas fa-trash"></i> Delete</button>
                    </form>
                ';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function create()
    {
        $kabupatenKota = KabupatenKota::all(); // Ambil semua kabupaten/kota
        return view('coverage_areas.form', compact('kabupatenKota'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',
            'desa_kelurahan_id' => 'required|integer',
            'kecamatan_id' => 'required|integer', // Validasi kecamatan_id
            'kabupaten_kota_id' => 'required|integer', // Validasi kabupaten_kota_id
        ]);

        CoverageArea::create($request->all());
        return redirect()->route('coverage_areas.index')->with('success', 'Coverage Area created successfully.');
    }

    public function edit(CoverageArea $coverageArea)
    {
        $kabupatenKota = KabupatenKota::all(); // Ambil semua kabupaten/kota
        return view('coverage_areas.form', compact('coverageArea', 'kabupatenKota'));
    }

    public function update(Request $request, CoverageArea $coverageArea)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',
            'desa_kelurahan_id' => 'required|integer',
            'kecamatan_id' => 'required|integer', // Validasi kecamatan_id
            'kabupaten_kota_id' => 'required|integer', // Validasi kabupaten_kota_id
        ]);

        $coverageArea->update($request->all());
        return redirect()->route('coverage_areas.index')->with('success', 'Coverage Area updated successfully.');
    }

    public function destroy(CoverageArea $coverageArea)
    {
        $coverageArea->delete();
        return redirect()->route('coverage_areas.index')->with('success', 'Coverage Area deleted successfully.');
    }
}
