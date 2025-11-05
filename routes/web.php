<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoverageAreaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InternetPackageController;
use App\Http\Controllers\PemberitahuanController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\GeneralSettingController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ImageUploadController;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PopupCardController;
use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\CustomAssetController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [FrontEndController::class, 'index'])->name('frontend.index');
Route::get('/notifications/{notification}', [PemberitahuanController::class, 'show'])->name('notifications.show');
Route::get('/internet-packages/{id}', [InternetPackageController::class, 'show'])->name('internet-packages.show');
Route::get('/diskons/{id}', [PromoController::class, 'show'])->name('diskons.show');
Route::get('/berita/{blog:slug}', [BlogController::class, 'show'])->name('frontend.berita');
Route::post('/contact', [ContactFormController::class, 'submit'])->name('contact.form.submit');
Route::get('/news', [FrontEndController::class, 'news'])->name('news');
Route::get('/notifications', [FrontEndController::class, 'notifications'])->name('notifications');
Route::get('/coverage', [FrontEndController::class, 'coverage'])->name('coverage');
Route::get('/promos', [FrontEndController::class, 'promos'])->name('promos');
Route::get('/settings', [FrontEndController::class, 'settings'])->name('settings');
Route::get('/packages', [FrontEndController::class, 'packages'])->name('packages');
Route::get('/testimonials', [FrontEndController::class, 'testimonials'])->name('testimonials');
Route::get('/tentang-kami', [FrontEndController::class, 'about'])->name('about');
Route::get('/blog-grid', [FrontEndController::class, 'blogGrid'])->name('frontend.blog.grid');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('frontend.blog.detail');
Route::get('/promo', [FrontEndController::class, 'promoIndex'])->name('frontend.promo.index');
Route::get('/promo/{id}', [FrontEndController::class, 'promoDetail'])->name('frontend.promo.detail');
Route::get('/pemberitahuan', [FrontEndController::class, 'pemberitahuanIndex'])->name('frontend.pemberitahuan.index');
Route::get('/pemberitahuan/{id}', [FrontEndController::class, 'pemberitahuanDetail'])->name('frontend.pemberitahuan.detail');
Route::get('/packages', [FrontEndController::class, 'packageindex'])->name('frontend.internet-packages.index');
Route::get('/packages/{id}', [FrontEndController::class, 'show'])->name('frontend.internet-packages.detail');
Route::get('/projects', [FrontEndController::class, 'projectIndex'])->name('frontend.projects.index');
Route::get('/projects/{id}', [FrontEndController::class, 'projectDetail'])->name('frontend.projects.detail');
Route::get('/coverage', [FrontEndController::class, 'coverageIndex'])->name('frontend.coverage.index');
Route::get('/sitemap', function () {
    $sitemap = Sitemap::create()
        ->add(Url::create('/'))
        ->add(Url::create('/blogs'));



    return $sitemap->toResponse(request());
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->prefix('admin')->group(function () {
    Route::resource('projects', ProjectController::class);
    Route::resource('coverage_areas', CoverageAreaController::class);
    Route::get('/coverage-areas/data', [CoverageAreaController::class, 'getData'])->name('coverage_areas.data');
    Route::resource('internet_packages', InternetPackageController::class)->middleware(['auth']);
    Route::resource('pemberitahuan', PemberitahuanController::class);
    Route::resource('blogs', BlogController::class);
    Route::resource('users', UserManagementController::class);
    Route::resource('promo', PromoController::class);
    Route::resource('partners', PartnerController::class);
    Route::post('/upload-image', [ImageUploadController::class, 'store'])->name('upload.image');
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('popup_cards', PopupCardController::class);
    Route::prefix('general-settings')->group(function () {
        Route::get('/', [GeneralSettingController::class, 'index'])->name('general_settings.index');
        Route::get('/edit', [GeneralSettingController::class, 'edit'])->name('general_settings.edit');
        Route::put('/update', [GeneralSettingController::class, 'update'])->name('general_settings.update');
    });
    Route::get('/wilayah', [WilayahController::class, 'index'])->name('wilayah.index');
    Route::post('/wilayah/kabupaten', [WilayahController::class, 'storeKabupaten'])->name('wilayah.store.kabupaten');
    Route::post('/wilayah/kecamatan', [WilayahController::class, 'storeKecamatan'])->name('wilayah.store.kecamatan');
    Route::post('/wilayah/desa', [WilayahController::class, 'storeDesa'])->name('wilayah.store.desa');
    Route::delete('/wilayah/{type}/{id}', [WilayahController::class, 'destroy'])->name('wilayah.destroy');
    Route::post('/wilayah/update/{type}/{id}', [WilayahController::class, 'update'])->name('wilayah.update');
    Route::get('/custom-assets', [CustomAssetController::class, 'index'])->name('custom-assets.index');
    Route::post('/custom-assets', [CustomAssetController::class, 'store'])->name('custom-assets.store');
    Route::delete('/custom-assets/{customAsset}', [CustomAssetController::class, 'destroy'])->name('custom-assets.destroy');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


});

