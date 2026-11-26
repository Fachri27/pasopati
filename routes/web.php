<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PetitionExportController;
use App\Http\Controllers\Auth\GoogleCommentLoginController;
use App\Http\Controllers\Fire\LaporanKomentarController;
use App\Http\Controllers\DataVisualizationController;
use App\Http\Controllers\DeforestoryController;
use App\Http\Controllers\EditorController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FellowshipController;
use App\Http\Controllers\FireController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PetitionController;
use App\Http\Controllers\ReferenceController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WebAuthn\WebAuthnLoginController;
use App\Http\Controllers\WebAuthn\WebAuthnRegisterController;
use App\Livewire\Auth\LoginForm;
use App\Livewire\Deforestory\DeforestoryCaseTable;
use App\Livewire\Deforestory\DeforestoryLaporanForm;
use App\Livewire\Deforestory\DeforestoryLaporanTable;
use App\Livewire\Deforestory\DeforestorySubscriberTable;
use App\Livewire\DataVisualization\DataVisualizationForm;
use App\Livewire\DataVisualization\DataVisualizationIndex;
use App\Livewire\Fellowship\FellowshipForm;
use App\Livewire\Fellowship\FellowshipTable;
use App\Livewire\KategoriForm;
use App\Livewire\KategoriTable;
use App\Livewire\Pages\PageForm;
use App\Livewire\Pages\PageTable;
use App\Livewire\Petition\PetitionForm;
use App\Livewire\Petition\PetitionSignatureList;
use App\Livewire\Petition\PetitionTable;
use App\Livewire\Reference\ReferenceIndex;
use App\Livewire\Users\UserForm;
use App\Livewire\Users\UserTable;
use Illuminate\Support\Facades\Route;

Route::middleware(['setlocale'])->prefix('{locale}')->where(['locale' => 'id|en'])->group(function () {
    // home (no locale in URL)
    Route::get('/', [PageController::class, 'indexUser'])->name('home');

    // Fire Pasopati — pantauan karhutla (berita dari CMS Event/Kejadian)
    Route::get('/fire', [FireController::class, 'index'])->name('fire');

    // Permalink satu event (pola Instagram): /{locale}/fire/<slug>. Pop-up
    // rincian event ini terbuka otomatis, dan OG meta memuat judul+gambar
    // event itu. Slug dibatasi kebab supaya tak menabrak segmen route lain.
    Route::get('/fire/{slug}', [FireController::class, 'show'])
        ->name('fire.event')
        ->where('slug', '[a-z0-9\-]+');

    // load more articles (infinite scroll)
    Route::get('/load-more-articles', [PageController::class, 'loadMoreArticles'])->name('articles.load-more');

    Route::get('/artikel/{expose_type}', [PageController::class, 'artikel'])->name('artikel.expose');

    Route::get('/fellowship', [FellowshipController::class, 'indexUser'])->name('fellowship-user');
    Route::get('/fellowship/{slug}', [FellowshipController::class, 'preview'])->name('fellowship.preview');

    Route::get('/artikel-fellowship', function () {
        return view('front.page-fellowship');
    })->name('artikel-fellowship');

    Route::get('/artikel-landing', function () {
        return view('front.page-expose');
    })->name('artikel-landing');

    Route::get('/ngopini/{slug}', [PageController::class, 'showNgopini'])->name('ngopini-show');

    Route::get('/ngopini-artikel', function () {
        return view('front.page-ngopini');
    })->name('ngopini');

    Route::get('/ngopini', [PageController::class, 'indexNgopini'])->name('ngopini.index');
    Route::get('/cbi', function () {
        return view('front.cbi');
    })->name('cbi');

    // Arsip kasus Deforestory (CMS-driven)
    Route::get('/deforestory', [DeforestoryController::class, 'index'])->name('deforestory');
    Route::get('/deforestory/{slug}', [DeforestoryController::class, 'show'])->name('deforestory.case');
    Route::get('/deforestory/{slug}/{laporanSlug}', [DeforestoryController::class, 'laporan'])->name('deforestory.case.laporan');
    Route::get('/deforestory-unsubscribe/{token}', [DeforestoryController::class, 'unsubscribe'])->name('deforestory.unsubscribe');

    // Petition
    Route::get('/petisi', [PetitionController::class, 'index'])->name('petition.index');
    Route::get('/petisi/{slug}', [PetitionController::class, 'show'])->name('petition.show');
    Route::post('/petisi/{slug}/sign', [PetitionController::class, 'sign'])
        ->middleware('throttle:5,1')
        ->name('petition.sign');
    Route::get('/petisi/verify/{token}', [PetitionController::class, 'verify'])->name('petition.verify');

    // Search route - harus sebelum catch-all route
    Route::get('/search', [SearchController::class, 'search'])->name('search');

    // Laporan "Off Track" (Earthsight × Auriga). Asetnya di public/mockups/off-track.
    // Naskahnya statis, jadi tiap bahasa punya view sendiri (off-track-id = terjemahan).
    // Harus di atas catch-all /{page_type}/{slug}: tanpa itu "expose/off-track"
    // dicari sebagai artikel CMS bertipe expose.
    Route::get('/expose/off-track', fn (string $locale) => view($locale === 'id' ? 'off-track-id' : 'off-track'))
        ->name('off-track');
    // Alamat lama (sebelum pindah ke bawah /expose) tetap sampai ke halaman yang sama.
    Route::get('/off-track', fn (string $locale) => redirect()->route('off-track', ['locale' => $locale]));

    // public catch-all page preview (at end)
    Route::get('/{page_type}/{slug}', [PageController::class, 'preview'])->name('show-page');
});

// Kolom komentar pada pop-up rincian laporan di /{locale}/fire. Di luar grup
// {locale} karena dipanggil lewat fetch dari Alpine, bukan dinavigasi — jadi
// URL-nya tetap sama untuk kedua bahasa. Kirim dibatasi supaya satu IP tidak
// bisa membanjiri komentar.
Route::get('/fire/laporan/{event}/komentar', [LaporanKomentarController::class, 'index'])
    ->name('fire.komentar.index');
Route::post('/fire/laporan/{event}/komentar', [LaporanKomentarController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('fire.komentar.store');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:admin,editor'])->group(function () {
    Route::get('/kategori', KategoriTable::class)->name('kategori.index');
    Route::get('/kategori/create', KategoriForm::class)->name('kategori.create');
    Route::get('/kategori/{kategoriId}/edit', KategoriForm::class)->name('kategori.edit');

    // fellowship (admin)
    Route::get('/admin/fellowship', FellowshipTable::class)->name('fellowship.index');
    Route::get('/admin/fellowship/create', FellowshipForm::class)->name('fellowship.create');
    Route::get('/admin/fellowship/edit/{fellowshipId}', FellowshipForm::class)->name('fellowship.edit');
    Route::get('/admin/fellowship/preview/{locale}/{slug}', [FellowshipController::class, 'preview'])->name('fellowship.preview.admin');

    // Pages
    Route::get('/pages', PageTable::class)->name('pages.index');
    Route::get('/pages/create', PageForm::class)->name('pages.create');
    Route::get('/pages/{pageId}/edit', PageForm::class)->name('pages.edit');
    Route::get('{locale}/{page_type}/{slug}/preview', [PageController::class, 'preview'])->name('page.preview');

    // User
    Route::get('/user/{userId}/edit', UserForm::class)->name('user.edit');

    // Petition admin
    Route::get('/admin/petisi', PetitionTable::class)->name('petition.admin.index');

    // Deforestory (admin CMS)
    Route::get('/admin/deforestory', DeforestoryCaseTable::class)->name('deforestory.index');
    Route::get('/admin/deforestory/{caseSlug}/laporan', DeforestoryLaporanTable::class)->name('deforestory.laporan.index');
    Route::get('/admin/deforestory/{caseSlug}/laporan/create', DeforestoryLaporanForm::class)->name('deforestory.laporan.create');
    Route::get('/admin/deforestory/laporan/{laporanId}/edit', DeforestoryLaporanForm::class)->name('deforestory.laporan.edit');
    Route::get('/admin/deforestory/subscribers', DeforestorySubscriberTable::class)->name('deforestory.subscribers');
    Route::get('/admin/petisi/create', PetitionForm::class)->name('petition.admin.create');
    Route::get('/admin/petisi/{petitionId}/edit', PetitionForm::class)->name('petition.admin.edit');
    Route::get('/admin/petisi/{petitionId}/signatures', PetitionSignatureList::class)->name('petition.admin.signatures');
    Route::get('/admin/petisi/{petitionId}/export-pdf', [PetitionExportController::class, 'exportPdf'])->name('petition.admin.export-pdf');

    // Reference — pustaka berkas sekaligus pemilih gambar editor TinyMCE.
    // Halaman yang sama dibuka dengan ?picker=1&modal=1 dari dalam modal
    // editor; parameternya dibaca ReferenceIndex::mount().
    Route::get('/admin/reference', ReferenceIndex::class)->name('reference.index');
    Route::get('/admin/reference/{id}/download', [ReferenceController::class, 'download'])
        ->whereNumber('id')
        ->name('reference.download');
    Route::get('/admin/reference/{id}/preview', [ReferenceController::class, 'preview'])
        ->whereNumber('id')
        ->name('reference.preview');

    // Data & Grafik — grafik yang disisipkan editor sebagai iframe embed.
    Route::get('/admin/data-grafik', DataVisualizationIndex::class)->name('data-visualizations.index');
    Route::get('/admin/data-grafik/create', DataVisualizationForm::class)->name('data-visualizations.create');
    Route::get('/admin/data-grafik/options', [DataVisualizationController::class, 'options'])
        ->name('data-visualizations.options');
    Route::get('/admin/data-grafik/{visualizationId}/edit', DataVisualizationForm::class)
        ->whereNumber('visualizationId')
        ->name('data-visualizations.edit');

    // Event / Kejadian (CRUD + pencarian lokasi via GeoServer/PostGIS).
    Route::get('/admin/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/admin/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/admin/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/admin/events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::get('/admin/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/admin/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/admin/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

    // Proxy internal untuk autocomplete lokasi. Sama-origin (web, pakai
    // session + middleware auth) jadi kredensial GeoServer/PostGIS tidak
    // pernah ter-expose ke frontend.
    Route::get('/api/locations/search', [EventController::class, 'searchLocations'])->name('api.locations.search');
    Route::get('/api/locations/{id}', [EventController::class, 'locationDetail'])->name('api.locations.detail');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/user', UserTable::class)->name('user.index');
    Route::get('/user/create', UserForm::class)->name('user.create');
});

Route::get('/login', LoginForm::class)->name('login');

// Masuk dengan biometrik (passkey). Pendaftaran perangkat hanya untuk yang
// sudah masuk; masuknya sendiri untuk tamu dan dibatasi lajunya.
Route::middleware('guest')->group(function () {
    Route::post('/webauthn/login/options', [WebAuthnLoginController::class, 'options'])
        ->middleware('throttle:20,1')->name('webauthn.login.options');
    Route::post('/webauthn/login', [WebAuthnLoginController::class, 'login'])
        ->middleware('throttle:10,1')->name('webauthn.login');
});
Route::middleware(['auth', 'role:admin,editor'])->group(function () {
    Route::post('/webauthn/register/options', [WebAuthnRegisterController::class, 'options'])->name('webauthn.register.options');
    Route::post('/webauthn/register', [WebAuthnRegisterController::class, 'register'])->name('webauthn.register');
});

Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();

    return redirect('/login');
})->name('logout');

// Login Google untuk kolom komentar (Laravel Socialite). PUBLIK — commenter
// bukan admin, role 'commenter' tidak lolos middleware role:admin,editor.
// Intended URL (halaman asal) dilewat via ?intended= supaya balik ke artikel.
Route::get('/comment/login/google', [GoogleCommentLoginController::class, 'redirectToGoogle'])
    ->name('comment.google.login');
Route::get('/comment/login/google/callback', [GoogleCommentLoginController::class, 'handleCallback'])
    ->name('comment.google.callback');
Route::get('/comment/logout', [GoogleCommentLoginController::class, 'logout'])
    ->name('comment.logout');

// Grafik publik. `embed` adalah yang ditanam editor ke dalam laporan lewat
// <iframe>, jadi harus bisa diakses pembaca tanpa login; `show` versi halaman
// penuh untuk dibagikan sebagai tautan. Keduanya hanya melayani grafik yang
// is_active — menonaktifkan grafik ikut mematikan yang sudah tersisip.
Route::get('/data-grafik/{id}', [DataVisualizationController::class, 'show'])
    ->whereNumber('id')
    ->name('data-visualizations.show');
Route::get('/embed/data-grafik/{id}', [DataVisualizationController::class, 'embed'])
    ->whereNumber('id')
    ->name('data-visualizations.embed');

// Pratinjau Deforestory.
//
// Berada di luar grup auth dengan sengaja: selain editor, halaman ini dibuka
// peninjau luar lewat tautan bertanda tangan yang dibuat dari CMS dan
// kedaluwarsa sendiri. Middleware deforestory.preview yang memutuskan —
// editor yang login, atau tanda tangan yang sah.
//
// Yang ditampilkan adalah view publik yang sama tanpa saringan status, jadi
// laporan draft ikut terlihat. Laporan yang ditandai terkunci masih menuntut
// password global sebelum isinya terbuka.
Route::middleware('deforestory.preview')->prefix('preview/deforestory')->group(function () {
    Route::get('/{caseSlug}/{locale?}', [DeforestoryController::class, 'previewCase'])
        ->where('locale', 'id|en')
        ->name('deforestory.case.preview');
    Route::get('/{caseSlug}/laporan/{laporanSlug}/{locale?}', [DeforestoryController::class, 'previewLaporan'])
        ->where('locale', 'id|en')
        ->name('deforestory.laporan.preview');
    Route::post('/{caseSlug}/laporan/{laporanSlug}/unlock', [DeforestoryController::class, 'unlockPreview'])
        ->middleware('throttle:10,1')
        ->name('deforestory.laporan.preview.unlock');
});

Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth']], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
});

// Route::post('/upload-editor-image', [EditorController::class, 'uploadEditorImage']);

Route::fallback(function () {
    return redirect('/');
});
