<?php
namespace App\Http\Controllers;
use App\Models\InternetPackage;
use App\Models\CoverageArea;
use App\Models\Promo;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $coverageAreas = CoverageArea::all(); // Retrieve all coverage areas
        $totalAreas = $coverageAreas->count(); // Count total coverage areas

        $internetPackages = InternetPackage::all(); // Retrieve all internet packages
        $totalPackages = $internetPackages->count(); // Count total internet packages

        $promo = Promo::all();
        $totalPromo = $promo->count();

        return view('dashboard', [
            'coverageAreas' => $coverageAreas,
            'totalAreas' => $totalAreas,
            'totalPromo' => $totalPromo,
            'totalPackages' => $totalPackages // Pass the total package count
        ]);
    }

}
