<?php

use App\Livewire\UnitProduksi;
use App\Livewire\UnitProduksiPaketManager;
use App\Models\UnitProduksiPaket;
use App\Models\User;
use Livewire\Livewire;

function makePaket(array $overrides = []): UnitProduksiPaket
{
    return UnitProduksiPaket::create([
        'nama' => 'Paket Uji',
        'harga' => 500000,
        'halaman' => 3,
        'waktu' => 7,
        'disk' => '1 GB',
        'email' => 2,
        'subdomain' => 3,
        'database' => 3,
        'setup' => 99000,
        'highlight' => false,
        'order' => 1,
        'is_active' => true,
        ...$overrides,
    ]);
}

test('admin can open unit produksi package manager from sidebar route', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

    $this->actingAs($admin)
        ->get(route('unit-produksi.index'))
        ->assertOk()
        ->assertSee('Unit Produksi')
        ->assertSee('Tambah Paket');
});

test('guru can manage unit produksi packages while siswa is forbidden', function () {
    $guru = User::factory()->create(['role' => 'guru', 'status' => 'active']);
    $siswa = User::factory()->create(['role' => 'siswa', 'status' => 'active']);

    $this->actingAs($guru)->get(route('unit-produksi.index'))->assertOk();
    $this->actingAs($siswa)->get(route('unit-produksi.index'))->assertForbidden();
});

test('admin can create and update a unit produksi package', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

    Livewire::actingAs($admin)
        ->test(UnitProduksiPaketManager::class)
        ->call('openCreateModal')
        ->set('nama', 'Starter')
        ->set('harga', 350000)
        ->set('halaman', 2)
        ->set('waktu', 5)
        ->set('disk', '2 GB')
        ->set('email', 1)
        ->set('subdomain', 1)
        ->set('database', 1)
        ->set('setup', 50000)
        ->set('order', 9)
        ->call('save')
        ->assertHasNoErrors();

    $paket = UnitProduksiPaket::where('nama', 'Starter')->firstOrFail();
    expect($paket->harga)->toBe(350000);

    Livewire::actingAs($admin)
        ->test(UnitProduksiPaketManager::class)
        ->call('openEditModal', $paket->id)
        ->set('harga', 400000)
        ->call('save')
        ->assertHasNoErrors();

    expect($paket->fresh()->harga)->toBe(400000);
});

test('public unit produksi page only shows active packages', function () {
    makePaket(['nama' => 'Paket Terlihat', 'order' => 1, 'is_active' => true]);
    makePaket(['nama' => 'Paket Tersembunyi', 'order' => 2, 'is_active' => false]);

    Livewire::test(UnitProduksi::class)
        ->assertSee('Paket Terlihat')
        ->assertDontSee('Paket Tersembunyi');
});

test('public unit produksi page falls back to default packages when table is empty', function () {
    Livewire::test(UnitProduksi::class)
        ->assertSee('UMKM')
        ->assertSee('499.000')
        ->assertSee('Business');
});
