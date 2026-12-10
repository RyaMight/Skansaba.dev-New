<?php

use App\Livewire\Admin\SiswaRplManager;
use App\Livewire\AlumniDetail;
use App\Livewire\AlumniManager;
use App\Livewire\AlumniPublic;
use App\Livewire\Auth\Login;
use App\Livewire\Beranda;
use App\Livewire\BeritaDetail;
use App\Livewire\BeritaManager;
use App\Livewire\BeritaPublic;
use App\Livewire\ContactMessageManager;
use App\Livewire\Dashboard;
use App\Livewire\DokumenKurikulumManager;
use App\Livewire\DokumenPublic;
use App\Livewire\FasilitasDetail;
use App\Livewire\FasilitasManager;
use App\Livewire\FasilitasPublic;
use App\Livewire\GaleriDetail;
use App\Livewire\GaleriManager;
use App\Livewire\GalleryPublic;
use App\Livewire\GlobalSettingsManager;
use App\Livewire\HubungiKami;
use App\Livewire\KaryaSiswaDetail;
use App\Livewire\KaryaSiswaManager;
use App\Livewire\KaryaSiswaPublic;
use App\Livewire\KaryaSiswaVerifikasi;
use App\Livewire\LandingPageSliderManager;
use App\Livewire\MitraManager;
use App\Livewire\PrestasiDetail;
use App\Livewire\PrestasiManager;
use App\Livewire\PrestasiPublic;
use App\Livewire\ProfilPublik;
use App\Livewire\ProspekKarirManager;
use App\Livewire\Settings;
use App\Livewire\Siswa\ModeratorKeamanan;
use App\Livewire\Siswa\ProfilDashboard;
use App\Livewire\Siswa\ProfilPublikEdit;
use App\Livewire\Siswa\SaluranSaya;
use App\Livewire\StrukturOrganisasiDetail;
use App\Livewire\StrukturOrganisasiPublic;
use App\Livewire\StrukturOrganisasiRplManager;
use App\Livewire\UnitProduksi;
use App\Livewire\UnitProduksiPaketManager;
use App\Livewire\UserManager;
use App\Models\Berita;
use App\Models\KaryaSiswa;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes (Unauthenticated)
|--------------------------------------------------------------------------
*/

Route::get('/', Beranda::class)->name('beranda');

// Sitemap XML dinamis (di-cache 1 jam)
Route::get('/sitemap.xml', function () {
    $xml = Cache::remember('sitemap_xml', 3600, function (): string {
        $urls = [
            ['loc' => route('beranda'), 'priority' => '1.0'],
            ['loc' => route('karya.public'), 'priority' => '0.9'],
            ['loc' => route('karya.public', ['tab' => 'profil']), 'priority' => '0.9'],
            ['loc' => route('prestasi.public'), 'priority' => '0.8'],
            ['loc' => route('berita.public'), 'priority' => '0.8'],
            ['loc' => route('alumni.public'), 'priority' => '0.7'],
            ['loc' => route('struktur-organisasi.public'), 'priority' => '0.7'],
            ['loc' => route('fasilitas.public'), 'priority' => '0.7'],
            ['loc' => route('unit-produksi'), 'priority' => '0.7'],
            ['loc' => route('dokumen.public'), 'priority' => '0.6'],
            ['loc' => route('gallery.public'), 'priority' => '0.6'],
            ['loc' => route('hubungi-kami'), 'priority' => '0.6'],
        ];

        Berita::where('status', 'published')->select(['slug', 'updated_at'])->chunk(100, function ($items) use (&$urls): void {
            foreach ($items as $item) {
                $urls[] = [
                    'loc' => route('berita.detail', $item->slug),
                    'lastmod' => $item->updated_at?->toAtomString(),
                    'priority' => '0.7',
                ];
            }
        });

        KaryaSiswa::where('status', 'published')->select(['id', 'updated_at'])->chunk(100, function ($items) use (&$urls): void {
            foreach ($items as $item) {
                $urls[] = [
                    'loc' => route('karya.detail', $item->id),
                    'lastmod' => $item->updated_at?->toAtomString(),
                    'priority' => '0.8',
                ];
            }
        });

        User::where('role', 'siswa')->select(['id', 'username', 'updated_at'])->chunk(200, function ($items) use (&$urls): void {
            foreach ($items as $user) {
                $urls[] = [
                    'loc' => route('profil.public', $user->username ?: $user->id),
                    'lastmod' => $user->updated_at?->toAtomString(),
                    'priority' => '0.6',
                ];
            }
        });

        $lines = ['<?xml version="1.0" encoding="UTF-8"?>', '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'];
        foreach ($urls as $u) {
            $lines[] = '  <url>';
            $lines[] = '    <loc>'.e($u['loc']).'</loc>';
            if (! empty($u['lastmod'])) {
                $lines[] = '    <lastmod>'.e($u['lastmod']).'</lastmod>';
            }
            $lines[] = '    <priority>'.e($u['priority']).'</priority>';
            $lines[] = '  </url>';
        }
        $lines[] = '</urlset>';

        return implode("\n", $lines);
    });

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

// Switch Language (Bilingual ID / EN & Google Translate Sync)
Route::get('/locale/{locale}', function (string $locale, Request $request) {
    if (! in_array($locale, ['id', 'en'], true)) {
        $locale = 'id';
    }

    session()->put('locale', $locale);
    session()->save();

    $cookieLocale = cookie()->forever('locale', $locale);
    $response = redirect()->back()->withCookie($cookieLocale);

    if ($locale === 'en') {
        $response->withCookie(cookie('googtrans', '/id/en', 60 * 24 * 365, '/', null, false, false));
    } else {
        $response->withCookie(cookie('googtrans', '/id/id', 60 * 24 * 365, '/', null, false, false));
    }

    return $response;
})->name('locale.switch');

// Alias for language switcher: /lang/{locale}
Route::get('/lang/{locale}', function (string $locale, Request $request) {
    return redirect()->route('locale.switch', ['locale' => $locale]);
})->name('lang.switch');

// Public pages
Route::get('/prestasi', PrestasiPublic::class)->name('prestasi.public');
Route::get('/prestasi/{id}', PrestasiDetail::class)->name('prestasi.detail');
Route::get('/berita', BeritaPublic::class)->name('berita.public');
Route::get('/berita/{slug}', BeritaDetail::class)->name('berita.detail');
Route::get('/struktur-organisasi', StrukturOrganisasiPublic::class)->name('struktur-organisasi.public');
Route::get('/struktur-organisasi/{id}', StrukturOrganisasiDetail::class)->name('struktur-organisasi.detail');
Route::get('/fasilitas', FasilitasPublic::class)->name('fasilitas.public');
Route::get('/fasilitas/{id}', FasilitasDetail::class)->name('fasilitas.detail');
Route::get('/karya', KaryaSiswaPublic::class)->name('karya.public');
Route::get('/karya/{id}', KaryaSiswaDetail::class)->name('karya.detail');
Route::get('/alumni', AlumniPublic::class)->name('alumni.public');
Route::get('/alumni/{id}', AlumniDetail::class)->name('alumni.detail');
Route::get('/unit-produksi', UnitProduksi::class)->name('unit-produksi');
Route::get('/hubungi-kami', HubungiKami::class)->name('hubungi-kami');
Route::get('/dokumen', DokumenPublic::class)->name('dokumen.public');
Route::get('/gallery', GalleryPublic::class)->name('gallery.public');
Route::get('/gallery/{id}', GaleriDetail::class)->name('gallery.detail');
Route::get('/profil/{slug}', ProfilPublik::class)->name('profil.public');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Dashboard - accessible by admin, guru, and siswa
    Route::get('/dashboard', Dashboard::class)
        ->middleware('role:admin,guru,siswa')
        ->name('dashboard');

    // Admin-only routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/landing-page-slider', LandingPageSliderManager::class)->name('landing-page-slider.index');
        Route::get('/admin/fasilitas', FasilitasManager::class)->name('fasilitas.index');
        Route::get('/admin/dokumen-kurikulum', DokumenKurikulumManager::class)->name('dokumen-kurikulum.index');
        Route::get('/admin/contact-messages', ContactMessageManager::class)->name('contact-messages.index');

        Route::get('/admin/prospek-karir', ProspekKarirManager::class)->name('prospek-karir.index');
        Route::get('/admin/berita', BeritaManager::class)->name('berita.index');
        Route::get('/admin/mitra', MitraManager::class)->name('mitra.index');
        Route::get('/admin/alumni', AlumniManager::class)->name('alumni.index');
        Route::get('/admin/users', UserManager::class)->name('users.index');
        Route::get('/admin/global-settings', GlobalSettingsManager::class)->name('global-settings.index');
    });

    // Admin and Guru routes
    Route::middleware('role:admin,guru')->group(function () {
        Route::get('/admin/struktur-organisasi-rpl', StrukturOrganisasiRplManager::class)->name('struktur-organisasi-rpl.index');
        Route::get('/admin/prestasi', PrestasiManager::class)->name('prestasi.index');
        Route::get('/admin/galeri', GaleriManager::class)->name('galeri.index');
        Route::get('/admin/unit-produksi', UnitProduksiPaketManager::class)->name('unit-produksi.index');
        Route::get('/admin/verifikasi-karya', KaryaSiswaVerifikasi::class)->name('karya-siswa.verifikasi');
    });

    // Admin, Guru, and Moderator routes — moderator hanya dapat mengelola Tech Stack dan status aktivasi akun siswa.
    Route::get('/admin/siswa-rpl', SiswaRplManager::class)
        ->middleware('role:admin,guru,moderator')
        ->name('siswa-rpl.index');

    // Admin, Guru, and Siswa routes
    Route::middleware('role:admin,guru,siswa')->group(function () {
        Route::get('/kelola/karya-siswa', KaryaSiswaManager::class)->name('karya-siswa.index');
    });

    // Siswa-only routes
    Route::middleware('role:siswa')->group(function () {
        Route::get('/siswa/profil', ProfilDashboard::class)->name('siswa.profil');
        Route::get('/siswa/profil-publik', ProfilPublikEdit::class)->name('siswa.profil-publik');
        Route::get('/siswa/saluran', SaluranSaya::class)->name('siswa.saluran');
    });

    // Moderator routes (siswa yang diberi mandat admin)
    Route::middleware('role:moderator')->group(function () {
        Route::get('/siswa/moderator/verifikasi-karya', KaryaSiswaVerifikasi::class)->name('moderator.verifikasi');
        Route::get('/siswa/moderator/keamanan', ModeratorKeamanan::class)->name('moderator.keamanan');
    });

    // Settings - accessible by all authenticated users
    Route::get('/settings', Settings::class)->name('settings');

    // Logout route
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');
    })->name('logout');
});

/**
 * --------------------------------------------------------------------------
 * Deploy Webhook (dipanggil GitHub Actions setelah push ke main)
 * --------------------------------------------------------------------------
 * Route ini berada di luar middleware auth, tetapi dilindungi token acak
 * dari secret DEPLOY_TOKEN. CSRF dikecualikan karena dipanggil server-ke-server.
 */
Route::post('/deploy-webhook/{token}', function (string $token) {
    abort_unless(
        filled(config('app.deploy_token')) && hash_equals(config('app.deploy_token'), $token),
        403
    );

    if (! function_exists('exec')) {
        return response()->json(['status' => 'error', 'message' => 'exec() disabled on web PHP'], 500);
    }

    set_time_limit(300);

    $cmd = implode(' && ', [
        'export PATH="/home/skansabadev/nodejs/bin:$PATH"',
        'export COMPOSER_HOME="/tmp/composer"',
        'cd ' . escapeshellarg(base_path()),
        'git fetch origin main',
        'git reset --hard origin/main',
        '/usr/local/bin/composer install --optimize-autoloader --no-dev --no-interaction',
        '/home/skansabadev/nodejs/bin/npm install',
        '/home/skansabadev/nodejs/bin/npm run build',
    ]) . ' 2>&1';

    $output = [];
    $exitCode = 0;
    exec($cmd, $output, $exitCode);

    if ($exitCode !== 0) {
        return response()->json([
            'status' => 'failed',
            'exit_code' => $exitCode,
            'output' => $output,
        ], 500);
    }

    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    \Illuminate\Support\Facades\Artisan::call('optimize');

    return response()->json([
        'status' => 'deployed',
        'output' => $output,
    ]);
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);