<?php

use App\Livewire\Admin\SiswaRplManager;
use App\Livewire\Auth\Login;
use App\Livewire\Components\SidebarMenu;
use App\Livewire\HubungiKami;
use App\Livewire\KaryaLikeButton;
use App\Livewire\KaryaSiswaPublic;
use App\Models\ContactMessage;
use App\Models\KaryaLike;
use App\Models\KaryaSiswa;
use App\Models\ModerationLog;
use App\Models\User;
use App\Services\MarkdownService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

test('markdown readme sanitizer blocks unquoted event handlers, entity javascript URLs, svg, and iframe while preserving safe GitHub HTML', function () {
    $service = app(MarkdownService::class);

    $payload = <<<'HTML'
<p align="center"><a href="https://contoh.dev" target="_blank"><img src="https://contoh.dev/badge.svg" alt="ok" width="120"></a></p>

<img src=x onerror=alert(1)>
<div onmouseover=alert(2)>Halo aman</div>
<a href="&#106;avascript:alert(3)">Klik</a>
<a href="java&#x09;script:alert(4)">Klik 2</a>
<svg onload=alert(5)><script>alert(6)</script></svg>
<iframe src="https://evil.example"></iframe>
<style>body { display: none; }</style>
HTML;

    $html = $service->parseReadme($payload);

    expect($html)
        ->not->toContain('onerror')
        ->not->toContain('onmouseover')
        ->not->toContain('onload')
        ->not->toContain('alert(')
        ->not->toContain('javascript:')
        ->not->toContain('<svg')
        ->not->toContain('<iframe')
        ->not->toContain('<style')
        ->toContain('align="center"')
        ->toContain('https://contoh.dev')
        ->toContain('rel="noopener noreferrer"')
        ->toContain('loading="lazy"')
        ->toContain('Halo aman');
});

test('hubungi kami traps honeypot bots and rate limits repeated submissions per IP', function () {
    RateLimiter::clear('contact-message:127.0.0.1');

    // Honeypot terisi -> tidak disimpan ke database
    Livewire::test(HubungiKami::class)
        ->set('name', 'Spam Bot')
        ->set('email', 'bot@example.com')
        ->set('message', 'Pesan spam panjang otomatis dari bot.')
        ->set('website', 'https://spam.example')
        ->call('submitMessage')
        ->assertSet('successMessage', fn ($v) => ! empty($v));

    expect(ContactMessage::count())->toBe(0);

    // 3 pengiriman valid berhasil, ke-4 kena rate limit
    for ($i = 1; $i <= 3; $i++) {
        Livewire::test(HubungiKami::class)
            ->set('name', "Pengirim {$i}")
            ->set('email', "user{$i}@example.com")
            ->set('message', 'Halo, ini pesan pertanyaan resmi yang cukup panjang.')
            ->call('submitMessage')
            ->assertHasNoErrors();
    }

    expect(ContactMessage::count())->toBe(3);

    Livewire::test(HubungiKami::class)
        ->set('name', 'Pengirim 4')
        ->set('email', 'user4@example.com')
        ->set('message', 'Pesan keempat yang seharusnya diblokir rate limit.')
        ->call('submitMessage')
        ->assertHasErrors(['form']);

    expect(ContactMessage::count())->toBe(3);
});

test('guest karya like button rate limits repeated cookie-less spam from same IP', function () {
    $siswa = User::factory()->create(['role' => 'siswa', 'status' => 'active']);
    $karya = KaryaSiswa::create([
        'user_id' => $siswa->id,
        'nama_siswa' => $siswa->name,
        'judul' => 'Karya Uji Rate Limit Like',
        'kategori' => 'Web',
        'kelas' => 'XI RPL 1',
        'tahun' => 2026,
        'status' => 'published',
        'published_at' => now(),
        'deskripsi' => 'Deskripsi uji coba rate limit like.',
    ]);

    RateLimiter::clear('karya-like:burst:127.0.0.1');
    RateLimiter::clear('karya-like:guest:'.$karya->id.':127.0.0.1');

    // 5 kali simulasi hapus cookie dari IP sama -> maksimal 3 like yang tersimpan
    for ($i = 0; $i < 5; $i++) {
        Livewire::test(KaryaLikeButton::class, ['karyaId' => $karya->id])
            ->call('toggle');
    }

    expect(KaryaLike::where('karya_siswa_id', $karya->id)->count())->toBe(3);
});

test('admin can bulk activate and deactivate selected students and guru skips moderators', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $guru = User::factory()->create(['role' => 'guru', 'status' => 'active']);
    $s1 = User::factory()->create(['role' => 'siswa', 'status' => 'inactive', 'nisn' => '19501']);
    $s2 = User::factory()->create(['role' => 'siswa', 'status' => 'inactive', 'nisn' => '19502']);
    $mod = User::factory()->create(['role' => 'siswa', 'status' => 'active', 'is_moderator' => true, 'nisn' => '19503']);

    // Admin aktivasi massal s1 & s2
    Livewire::actingAs($admin)
        ->test(SiswaRplManager::class)
        ->set('selectedStudentIds', [$s1->id, $s2->id])
        ->call('bulkSetStatus', 'active')
        ->assertHasNoErrors();

    expect($s1->fresh()->status)->toBe('active');
    expect($s2->fresh()->status)->toBe('active');
    expect(ModerationLog::where('action', 'account.bulk_activated')->exists())->toBeTrue();

    // Guru mencoba nonaktifkan massal termasuk moderator -> moderator tidak tersentuh
    Livewire::actingAs($guru)
        ->test(SiswaRplManager::class)
        ->set('selectedStudentIds', [$s1->id, $mod->id])
        ->call('bulkSetStatus', 'inactive')
        ->assertHasNoErrors();

    expect($s1->fresh()->status)->toBe('inactive');
    expect($mod->fresh()->status)->toBe('active');
});

test('public profil siswa paginates server-side, filters by jurusan, and never exposes kelas publicly', function () {
    foreach (range(1, 14) as $i) {
        User::factory()->create([
            'role' => 'siswa',
            'status' => 'inactive',
            'name' => sprintf('Siswa Kelas A %02d', $i),
            'kelas' => 'X RPL 1',
            'jurusan' => 'RPL',
        ]);
    }

    $tkjStudent = User::factory()->create([
        'role' => 'siswa',
        'status' => 'inactive',
        'name' => 'Zaki Jurusan TKJ',
        'kelas' => 'X TKJ 1',
        'jurusan' => 'TKJ',
    ]);

    Livewire::test(KaryaSiswaPublic::class, ['activeTab' => 'profil'])
        ->assertSee('Menampilkan 1–12 dari 15 siswa')
        ->assertDontSee($tkjStudent->name)
        ->assertDontSee('X RPL 1')
        ->assertDontSee('X TKJ 1')
        ->set('filterJurusan', 'TKJ')
        ->assertSee($tkjStudent->name)
        ->assertDontSee('X TKJ 1')
        ->assertDontSee('Siswa Kelas A 01');
});

test('seo opengraph meta tags, sitemap xml, custom 404 page, and unit produksi sidebar link work', function () {
    Cache::forget('sitemap_xml');

    $siswa = User::factory()->create([
        'role' => 'siswa',
        'status' => 'inactive',
        'name' => 'Nadia SEO Test',
        'username' => 'nadia-seo-test',
        'kelas' => 'XI RPL 2',
        'bio' => 'Pengembang aplikasi web SMKN 1 Bantul.',
    ]);

    // OpenGraph & canonical pada profil publik
    $this->get(route('profil.public', $siswa->username))
        ->assertOk()
        ->assertSee('property="og:title"', false)
        ->assertSee('property="og:type" content="profile"', false)
        ->assertSee('rel="canonical"', false);

    // Sitemap XML valid & memuat profil publik
    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false)
        ->assertSee(route('profil.public', $siswa->username));

    // Halaman 404 kustom
    $this->get('/halaman-yang-tidak-pernah-ada-xyz')
        ->assertNotFound()
        ->assertSee('Halaman Tidak Ditemukan');

    // Sidebar Unit Produksi memakai halaman kelola (CMS), bukan halaman publik
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    Livewire::actingAs($admin)
        ->test(SidebarMenu::class)
        ->assertViewHas('menuItems', function (array $items): bool {
            $unit = collect($items)->firstWhere('key', 'unit_produksi');

            return $unit && ($unit['route'] ?? null) === 'unit-produksi.index' && empty($unit['url']);
        });
});

test('student and admin names are protected with notranslate and translate=no attributes', function () {
    $siswa = User::factory()->create([
        'role' => 'siswa',
        'status' => 'inactive',
        'name' => 'Cahya Putra Agung',
        'username' => 'cahya-putra-agung',
        'kelas' => 'X RPL 1',
    ]);

    // Kartu profil siswa di /karya?tab=profil
    Livewire::test(KaryaSiswaPublic::class, ['activeTab' => 'profil'])
        ->assertSeeHtml('notranslate" translate="no" title="Cahya Putra Agung"');

    // Halaman profil publik (/profil/{slug})
    $this->get(route('profil.public', $siswa->username))
        ->assertOk()
        ->assertSeeHtml('notranslate" translate="no">Cahya Putra Agung</h1>')
        ->assertSeeHtml('notranslate" translate="no">&#64;cahya-putra-agung</p>');

    // Nama admin di modal Help halaman login
    Livewire::test(Login::class)
        ->call('openHelp', 'activation')
        ->assertSeeHtml('class="min-w-0 notranslate" translate="no"')
        ->assertSee('Kalis')
        ->assertSee('Azka')
        ->assertSee('Arya')
        ->assertSee('Rishafy');
});

test('guest and app layouts render unified favicon links without conflicting icons', function () {
    $siswa = User::factory()->create(['role' => 'siswa', 'status' => 'active']);

    $this->get('/')
        ->assertOk()
        ->assertSeeHtml('favicon.svg?v=3')
        ->assertSeeHtml('favicon.png?v=3')
        ->assertSeeHtml('favicon.ico?v=3')
        ->assertDontSeeHtml('logos/favicon_skansaba.webp?v=');

    $this->actingAs($siswa)
        ->get(route('siswa.profil'))
        ->assertOk()
        ->assertSeeHtml('favicon.svg?v=3')
        ->assertSeeHtml('favicon.png?v=3')
        ->assertDontSeeHtml('logos/favicon_skansaba.webp?v=');
});
