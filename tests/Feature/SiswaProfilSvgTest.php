<?php

use App\Livewire\Siswa\ProfilPublikEdit;
use App\Models\ProfilAset;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

function profilSvgUser(array $attributes = []): User
{
    return User::factory()->create(array_merge([
        'name' => 'Siswa Test',
        'email' => 'svg-test-'.uniqid().'@rpl.sch.id',
        'password' => bcrypt('password123'),
        'role' => 'siswa',
        'status' => 'active',
    ], $attributes));
}

function profilSvgCleanFile(): UploadedFile
{
    $svg = <<<'SVG'
        <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
            <rect width="100" height="100" fill="#0284c7"/>
            <text x="50" y="55" text-anchor="middle" fill="#fff" font-size="14">RPL</text>
        </svg>
        SVG;

    return UploadedFile::fake()->createWithContent('info-card.svg', $svg);
}

test('fitur aset svg hanya tampil untuk nis 18333', function () {
    $allowed = profilSvgUser(['nisn' => '18333']);
    $other = profilSvgUser(['nisn' => '99999']);

    Livewire::actingAs($allowed)
        ->test(ProfilPublikEdit::class)
        ->assertSee('Aset SVG README');

    Livewire::actingAs($other)
        ->test(ProfilPublikEdit::class)
        ->assertDontSee('Aset SVG README');
});

test('akun selain nis 18333 tidak bisa mengunggah svg', function () {
    Storage::fake('public');

    $other = profilSvgUser(['nisn' => '99999']);

    Livewire::actingAs($other)
        ->test(ProfilPublikEdit::class)
        ->set('fileSvg', profilSvgCleanFile())
        ->call('uploadSvg')
        ->assertForbidden();

    expect(ProfilAset::where('user_id', $other->id)->exists())->toBeFalse();
});

test('svg valid bisa diunggah dan disimpan per akun', function () {
    Storage::fake('public');

    $user = profilSvgUser(['nisn' => '18333']);

    Livewire::actingAs($user)
        ->test(ProfilPublikEdit::class)
        ->set('fileSvg', profilSvgCleanFile())
        ->call('uploadSvg')
        ->assertHasNoErrors();

    $aset = ProfilAset::where('user_id', $user->id)->first();

    expect($aset)->not->toBeNull()
        ->and($aset->path)->toStartWith('users/svg/u'.$user->id.'/')
        ->and(Storage::disk('public')->exists($aset->path))->toBeTrue()
        ->and(Storage::disk('public')->get($aset->path))->toContain('<svg')
        ->and($aset->nama_file)->toContain('info-card');
});

test('svg berbahaya dibersihkan saat diunggah', function () {
    Storage::fake('public');

    $user = profilSvgUser(['nisn' => '18333']);

    $malicious = <<<'SVG'
        <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
            <script>alert('xss')</script>
            <rect width="100" height="100" fill="#0284c7" onclick="alert('xss')"/>
        </svg>
        SVG;

    Livewire::actingAs($user)
        ->test(ProfilPublikEdit::class)
        ->set('fileSvg', UploadedFile::fake()->createWithContent('evil.svg', $malicious))
        ->call('uploadSvg')
        ->assertHasNoErrors();

    $aset = ProfilAset::where('user_id', $user->id)->firstOrFail();
    $content = strtolower(Storage::disk('public')->get($aset->path));

    expect($content)
        ->not->toContain('<script')
        ->not->toContain('onclick')
        ->not->toContain('alert(');
});

test('animasi smil tetap hidup setelah sanitasi', function () {
    Storage::fake('public');

    $user = profilSvgUser(['nisn' => '18333']);

    $animated = <<<'SVG'
        <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
            <clipPath id="r0"><rect x="0" y="0" height="10" width="0"><animate attributeName="width" from="0" to="100" dur="0.5s" fill="freeze"/></rect></clipPath>
            <rect width="100" height="100" fill="#0284c7" clip-path="url(#r0)"/>
            <g opacity="0" transform="translate(0,5)">
                <text x="10" y="50" fill="#fff">teks</text>
                <animateTransform attributeName="transform" type="translate" from="0 5" to="0 0" dur="0.4s" fill="freeze" calcMode="spline" keySplines="0.2 0.8 0.2 1"/>
                <animate attributeName="opacity" from="0" to="1" dur="0.4s" fill="freeze"/>
            </g>
        </svg>
        SVG;

    Livewire::actingAs($user)
        ->test(ProfilPublikEdit::class)
        ->set('fileSvg', UploadedFile::fake()->createWithContent('animasi.svg', $animated))
        ->call('uploadSvg')
        ->assertHasNoErrors();

    $aset = ProfilAset::where('user_id', $user->id)->firstOrFail();
    $content = Storage::disk('public')->get($aset->path);

    expect($content)
        ->toContain('<animate')
        ->toContain('<animateTransform')
        ->toContain('attributeName="opacity"');
});
