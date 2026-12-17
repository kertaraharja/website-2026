<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\PromotionController;
use App\Http\Controllers\Web\NewsController;
use App\Http\Controllers\Web\BranchController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\EFormController;
use App\Http\Controllers\Web\TentangKamiController;
use App\Http\Controllers\Web\BoardMemberController;
use App\Http\Controllers\Web\LayananController;
use App\Http\Controllers\Web\SitemapController;
use Illuminate\Support\Facades\Route;

// use Illuminate\Support\Facades\Artisan;
// Route::get('/buat-link', function () {
//     Artisan::call('storage:link');
//     return 'Storage link berhasil dibuat!';
// });

Route::get('/', [HomeController::class, 'index'])->name('home');

// Generated, not static files in public/ — so they can never drift from the
// routes/content that actually exist. robots.txt used to be a static file;
// it's removed (see .gitignore note) so this route is the one actually
// served.
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/produk/{type}', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{type}/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/promosi', [PromotionController::class, 'index'])->name('promotions.index');
Route::get('/promosi/{slug}', [PromotionController::class, 'show'])->name('promotions.show');

Route::get('/admin/image-preview/{key}', \App\Http\Controllers\Web\ImagePreviewController::class)
    ->middleware('auth')
    ->where('key', \App\Support\WebsiteImages::keyPattern())
    ->name('admin.image-preview');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/jaringan-kantor', [BranchController::class, 'index'])->name('branches.index');

Route::get('/laporan-publikasi', [ReportController::class, 'index'])->name('reports.index');

Route::get('/hubungi-kami', [ContactController::class, 'index'])->name('contact.index');
Route::post('/hubungi-kami', [ContactController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('contact.store');

Route::get('/buka-rekening', [EFormController::class, 'create'])->name('eform.create');
Route::post('/buka-rekening', [EFormController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('eform.store');

Route::get('/tentang-kami', [TentangKamiController::class, 'index'])->name('tentang-kami.index');
Route::get('/tentang-kami/pengurus', [BoardMemberController::class, 'index'])->name('tentang-kami.pengurus');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
// Ketiganya sengaja diarahkan ke LayananController@show (bukan Route::view
// langsung) supaya kalau ada Service CMS dengan slug yang sama, kontennya
// yang menang — sebelumnya route static ini selalu didahulukan tanpa peduli
// ada data CMS-nya atau enggak. Nama route & URL-nya tetap sama persis
// (dipakai di header, home/partials/services.blade.php, FooterLinkResource).
Route::get('/layanan/jemput-dana', [LayananController::class, 'show'])->defaults('slug', 'jemput-dana')->name('layanan.jemput-dana');
Route::get('/layanan/customer-services', [LayananController::class, 'show'])->defaults('slug', 'customer-services')->name('layanan.customer-services');
Route::get('/layanan/simulasi-pinjaman', [LayananController::class, 'show'])->defaults('slug', 'simulasi-pinjaman')->name('layanan.simulasi-pinjaman');
Route::get('/layanan/{slug}', [LayananController::class, 'show'])->name('layanan.show');
Route::get('/informasi', [NewsController::class, 'informasi'])->name('informasi.index');

// Lampiran e-form (KTP/selfie/dokumen) — disk privat, admin-only. Otorisasi
// detail (role/permission) dicek di controller-nya sendiri, 'auth' di sini
// cuma gerbang pertama (harus login dulu).
Route::get('/admin/eform-media/{media}', [\App\Http\Controllers\Admin\EFormMediaController::class, 'show'])
    ->middleware('auth')
    ->name('admin.eform-media.show');

// Filament panel login bawaan (->login()) sudah dicopot dari AdminPanelProvider
// sejak login page di-custom (lihat resources/views/auth/login.blade.php), jadi
// /admin/login sendiri sudah tidak terdaftar. Redirect ini cuma jaga-jaga buat
// bookmark/link lama yang masih nunjuk ke URL default Filament tsb.
Route::redirect('/admin/login', '/login');

require __DIR__ . '/auth.php';
