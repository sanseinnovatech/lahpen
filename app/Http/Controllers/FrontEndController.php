<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Pemberitahuan;
use App\Models\CoverageArea;
use App\Models\Promo;
use App\Models\GeneralSetting;
use App\Models\InternetPackage;
use App\Models\Testimonial;
use App\Models\PopupCard;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\KabupatenKota;
use App\Models\Kecamatan;
use App\Models\DesaKelurahan;

class FrontEndController extends Controller
{
    public function index()
    {
        // Fetch data from the models
        $blogs = Blog::latest()->take(8)->get();
        $notifications = Pemberitahuan::latest()->take(8)->get();
        $coverageAreas = CoverageArea::all();
        $promos = Promo::all();
        $generalSettings = GeneralSetting::first();
        $internetPackages = InternetPackage::all();
        $testimonials = Testimonial::latest()->take(10)->get(); // Fetch latest 5 testimonials
        $popupCards = PopupCard::latest()->take(5)->get(); // Fetch the latest 5 popup cards

        // Pass data to the view
        return view('frontend', compact(
            'blogs',
            'popupCards',
            'notifications',
            'generalSettings',
            'coverageAreas',
            'promos',
            'internetPackages',
            'testimonials'
        ));
    }
    public function blogGrid()
    {
        // Fetch data from the models
        $blogs = Blog::latest()->take(8)->get();
        $notifications = Pemberitahuan::latest()->take(8)->get();
        $coverageAreas = CoverageArea::all();
        $promos = Promo::all();
        $generalSettings = GeneralSetting::first();
        $internetPackages = InternetPackage::all();
        $testimonials = Testimonial::latest()->take(10)->get(); // Fetch latest 5 testimonials
        $popupCards = PopupCard::latest()->take(5)->get(); // Fetch the latest 5 popup cards

        // Pass data to the view
        return view('frontend.blog-grid', compact(
            'blogs',
            'popupCards',
            'notifications',
            'generalSettings',
            'coverageAreas',
            'promos',
            'internetPackages',
            'testimonials'
        ));
    }
    public function about()
    {
        // Fetch data from the models
        $blogs = Blog::latest()->take(8)->get();
        $notifications = Pemberitahuan::latest()->take(8)->get();
        $coverageAreas = CoverageArea::all();
        $promos = Promo::all();
        $generalSettings = GeneralSetting::first();
        $internetPackages = InternetPackage::all();
        $testimonials = Testimonial::latest()->take(10)->get(); // Fetch latest 5 testimonials
        $popupCards = PopupCard::latest()->take(5)->get(); // Fetch the latest 5 popup cards

        // Pass data to the view
        return view('frontend.about', compact(
            'blogs',
            'popupCards',
            'notifications',
            'generalSettings',
            'coverageAreas',
            'promos',
            'internetPackages',
            'testimonials'
        ));
    }
    public function news()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('frontend.news', compact('blogs'));
    }

    public function notifications()
    {
        $notifications = Pemberitahuan::latest()->paginate(10);
        return view('frontend.notifications', [

            'notifications' => $notifications,

        ]);
    }

    public function coverage()
    {
        $coverageAreas = CoverageArea::all();
        return view('frontend.coverage', compact('coverageAreas'));
    }

    public function promos()
    {
        $promos = Promo::all();
        return view('frontend.promos', compact('promos'));
    }

    public function settings()
    {
        $generalSettings = GeneralSetting::first();
        return view('frontend.settings', compact('generalSettings'));
    }

    public function packages()
    {
        $internetPackages = InternetPackage::all();
        return view('frontend.packages', compact('internetPackages'));
    }

    public function testimonials()
    {
        $testimonials = Testimonial::latest()->paginate(10);
        return view('frontend.testimonials', compact('testimonials'));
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
public function pemberitahuanIndex()
{
    // Ambil pemberitahuan berdasarkan ID
    $pemberitahuan = Pemberitahuan::latest()->paginate(10);
    // Fetch data tambahan
    $blogs = Blog::latest()->take(8)->get();
    $notifications = Pemberitahuan::latest()->take(8)->get();
    $coverageAreas = CoverageArea::all();
    $promos = Promo::all();
    $generalSettings = GeneralSetting::first();
    $internetPackages = InternetPackage::all();
    $testimonials = Testimonial::latest()->take(10)->get();
    $popupCards = PopupCard::latest()->take(5)->get();

    // Kirim data ke view
    return view('frontend.pemberitahuan-index', compact(
        'pemberitahuan', // Pastikan ini dikirim
        'blogs',
        'popupCards',
        'notifications',
        'generalSettings',
        'coverageAreas',
        'promos',
        'internetPackages',
        'testimonials'
    ));
}
    public function pemberitahuanDetail($id)
    {
        // Ambil pemberitahuan berdasarkan ID
        $notification = Pemberitahuan::findOrFail($id);

        // Fetch data tambahan
        $blogs = Blog::latest()->take(8)->get();
        $notifications = Pemberitahuan::latest()->take(8)->get();
        $coverageAreas = CoverageArea::all();
        $promos = Promo::all();
        $generalSettings = GeneralSetting::first();
        $internetPackages = InternetPackage::all();
        $testimonials = Testimonial::latest()->take(10)->get();
        $popupCards = PopupCard::latest()->take(5)->get();

        // Kirim data ke view
        return view('frontend.pemberitahuan-detail', compact(
            'notification', // Pastikan ini dikirim
            'blogs',
            'popupCards',
            'notifications',
            'generalSettings',
            'coverageAreas',
            'promos',
            'internetPackages',
            'testimonials'
        ));
    }
    public function promoIndex()
    {
        // Fetch data tambahan
        $blogs = Blog::latest()->take(8)->get();
        $notifications = Pemberitahuan::latest()->take(8)->get();
        $coverageAreas = CoverageArea::all();
        $promos = Promo::all();
        $generalSettings = GeneralSetting::first();
        $internetPackages = InternetPackage::all();
        $testimonials = Testimonial::latest()->take(10)->get();
        $popupCards = PopupCard::latest()->get(); // Ambil semua promo terbaru

        // Kirim data ke view
        return view('frontend.promo-index', compact(
            'blogs',
            'popupCards',
            'notifications',
            'generalSettings',
            'coverageAreas',
            'promos',
            'internetPackages',
            'testimonials'
        ));
    }

    public function promoDetail($id)
    {
        // Ambil pemberitahuan berdasarkan ID
        $promo = Promo::findOrFail($id);

        // Fetch data tambahan
        $blogs = Blog::latest()->take(8)->get();
        $notifications = Pemberitahuan::latest()->take(8)->get();
        $coverageAreas = CoverageArea::all();
        $promos = Promo::all();
        $generalSettings = GeneralSetting::first();
        $internetPackages = InternetPackage::all();
        $testimonials = Testimonial::latest()->take(10)->get();
        $popupCards = PopupCard::latest()->take(5)->get();
        $relatedPromos = Promo::latest()->take(4)->get(); // Ambil 4 promo terbaru

        // Kirim data ke view
        return view('frontend.promo-detail', compact(
            'promo', // Pastikan ini dikirim
            'blogs',
            'popupCards',
            'notifications',
            'generalSettings',
            'coverageAreas',
            'promos',
            'internetPackages',
            'testimonials'
        ));
    }
    public function packageIndex()
    {
        // Ambil data dari database
        $blogs = Blog::latest()->take(8)->get();
        $notifications = Pemberitahuan::latest()->take(8)->get();
        $coverageAreas = CoverageArea::all();
        $promos = Promo::all();
        $generalSettings = GeneralSetting::first();
        $internetPackages = InternetPackage::all();
        $testimonials = Testimonial::latest()->take(10)->get();
        $packages = InternetPackage::paginate(10);

        // ✅ Tambahkan $popupCards sebelum compact()
        $popupCards = PopupCard::latest()->get();

        // Kirim data ke view
        return view('frontend.internet-packages-index', compact(
            'blogs',
            'popupCards', // ✅ Sekarang sudah dideklarasikan
            'notifications',
            'generalSettings',
            'coverageAreas',
            'promos',
            'internetPackages',
            'testimonials',
            'packages'
        ));
    }
    public function projectIndex()
    {
        // Ambil semua project dengan pagination dan pencarian
        $search = request()->input('search');
        $projects = Project::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%')
                             ->orWhere('description', 'like', '%' . $search . '%');
            })
            ->with('images')
            ->paginate(10);

        // Fetch data tambahan
        $blogs = Blog::latest()->take(8)->get();
        $notifications = Pemberitahuan::latest()->take(8)->get();
        $coverageAreas = CoverageArea::all();
        $promos = Promo::all();
        $generalSettings = GeneralSetting::first();
        $internetPackages = InternetPackage::all();
        $testimonials = Testimonial::latest()->take(10)->get();
        $popupCards = PopupCard::latest()->get();

        // Kirim data ke view
        return view('frontend.projects-index', compact(
            'projects',
            'search',
            'blogs',
            'popupCards',
            'notifications',
            'generalSettings',
            'coverageAreas',
            'promos',
            'internetPackages',
            'testimonials'
        ));
    }

    // Menampilkan detail project berdasarkan ID
    public function projectDetail($id)
    {
        $project = Project::with('images')->findOrFail($id);

        // Fetch data tambahan
        $blogs = Blog::latest()->take(8)->get();
        $notifications = Pemberitahuan::latest()->take(8)->get();
        $coverageAreas = CoverageArea::all();
        $promos = Promo::all();
        $generalSettings = GeneralSetting::first();
        $internetPackages = InternetPackage::all();
        $testimonials = Testimonial::latest()->take(10)->get();
        $popupCards = PopupCard::latest()->take(5)->get();
        $relatedProjects = Project::latest()->take(4)->get(); // Ambil 4 project terbaru

        // Kirim data ke view
        return view('frontend.project-detail', compact(
            'project',
            'blogs',
            'popupCards',
            'notifications',
            'generalSettings',
            'coverageAreas',
            'promos',
            'internetPackages',
            'testimonials',
            'relatedProjects'
        ));
    }
    public function coverageIndex(Request $request)
    {
        // Ambil data cakupan area dengan filter pencarian
        $search = request()->input('search');
        $coverageAreas = CoverageArea::with('kabupatenKota', 'kecamatan', 'desaKelurahan')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhereHas('kabupatenKota', function ($q) use ($search) {
                                 $q->where('name', 'like', "%{$search}%");
                             });
            })
            ->paginate(10);

        // Fetch data tambahan
        $blogs = Blog::latest()->take(8)->get();
        $notifications = Pemberitahuan::latest()->take(8)->get();
        $coverageAreasAll = CoverageArea::all(); // Semua area untuk peta
        $promos = Promo::all();
        $generalSettings = GeneralSetting::first();
        $internetPackages = InternetPackage::all();
        $testimonials = Testimonial::latest()->take(10)->get();
        $popupCards = PopupCard::latest()->get();
        $kabupatenKota = KabupatenKota::all();

        // Kirim data ke view
        return view('frontend.coverage-index', compact(
            'coverageAreas',
            'search',
            'blogs',
            'popupCards',
            'notifications',
            'generalSettings',
            'coverageAreasAll',
            'promos',
            'internetPackages',
            'testimonials',
            'kabupatenKota'
        ));
    }
}
