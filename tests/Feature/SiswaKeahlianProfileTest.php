<?php

namespace Tests\Feature;

use App\Livewire\Admin\SiswaRplManager;
use App\Livewire\KaryaSiswaDetail;
use App\Livewire\Siswa\Profil;
use App\Livewire\Siswa\ProfilDashboard;
use App\Livewire\Siswa\ProfilPublikEdit;
use App\Models\KaryaSiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiswaKeahlianProfileTest extends TestCase
{
    use RefreshDatabase;

    private function makeSiswa(array $attrs = []): User
    {
        return User::create(array_merge([
            'name' => 'Ahmad Syahputra',
            'email' => 'ahmad'.rand(1, 99999).'@rpl.sch.id',
            'password' => bcrypt('password123'),
            'role' => 'siswa',
            'status' => 'active',
            'kelas' => 'XII RPL 1',
            'keahlian' => 'Laravel, Tailwind CSS, Vue.js',
        ], $attrs));
    }

    public function test_keahlian_terlihat_di_profil_siswa_tetapi_tidak_bisa_diedit_siswa(): void
    {
        $siswa = $this->makeSiswa();

        $this->actingAs($siswa);

        Livewire::test(Profil::class)
            ->assertSee('Tech Stack:')
            ->assertSee('Laravel')
            ->assertSee('Tailwind CSS')
            ->assertSee('Vue.js')
            ->set('bio', 'Bio baru dari siswa.')
            ->call('saveProfile')
            ->assertHasNoErrors();

        $this->assertEquals('Laravel, Tailwind CSS, Vue.js', $siswa->fresh()->keahlian);
        $this->assertEquals(['Laravel', 'Tailwind CSS', 'Vue.js'], $siswa->fresh()->keahlian_list);
    }

    public function test_keahlian_terlihat_di_profil_dashboard(): void
    {
        $siswa = $this->makeSiswa();

        $this->actingAs($siswa);

        Livewire::test(ProfilDashboard::class)
            ->assertSee('Tech Stack:')
            ->assertSee('Laravel')
            ->assertSee('Tailwind CSS')
            ->assertSee('Vue.js');
    }

    public function test_keahlian_terlihat_di_profil_publik_edit_header(): void
    {
        $siswa = $this->makeSiswa();

        $this->actingAs($siswa);

        Livewire::test(ProfilPublikEdit::class)
            ->assertSee('Tech Stack:')
            ->assertSee('Laravel')
            ->assertSee('Tailwind CSS');
    }

    public function test_keahlian_terlihat_di_profil_publik(): void
    {
        $siswa = $this->makeSiswa(['username' => 'ahmad-syah']);

        $this->get('/profil/ahmad-syah')
            ->assertOk()
            ->assertSee('Keahlian & Tech Stack')
            ->assertSee('Laravel')
            ->assertSee('Tailwind CSS')
            ->assertSee('Vue.js');
    }

    public function test_keahlian_penulis_terlihat_di_detail_karya_siswa(): void
    {
        $siswa = $this->makeSiswa([
            'keahlian' => 'Laravel, PostgreSQL',
            'verified_tags' => 'Web Development',
        ]);

        $karya = KaryaSiswa::create([
            'user_id' => $siswa->id,
            'judul' => 'Aplikasi Perpustakaan Sekolah',
            'deskripsi' => 'Aplikasi web untuk manajemen sirkulasi buku.',
            'kategori' => 'Web App',
            'teknologi' => ['Laravel', 'PostgreSQL'],
            'nama_siswa' => $siswa->name,
            'kelas' => $siswa->kelas,
            'tahun' => 2026,
            'status' => 'published',
            'published_at' => now(),
        ]);

        Livewire::test(KaryaSiswaDetail::class, ['id' => $karya->id])
            ->assertSee($siswa->name)
            ->assertSee('Penulis & Pembuat Karya')
            ->assertSee('Web Development')
            ->assertSee('Verified')
            ->assertSee('Laravel')
            ->assertSee('PostgreSQL');
    }

    public function test_tech_stack_hanya_bisa_dikelola_admin_guru_atau_moderator(): void
    {
        $siswa = $this->makeSiswa([
            'keahlian' => 'PHP, Laravel',
            'verified_tags' => 'Web Development',
        ]);

        $admin = User::create([
            'name' => 'Admin RPL',
            'email' => 'admin'.rand(1, 99999).'@rpl.sch.id',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // 6 tech stack items -> ditolak
        Livewire::actingAs($admin)
            ->test(SiswaRplManager::class)
            ->call('openTechStackModal', $siswa->id)
            ->set('techStack', 'PHP, Laravel, Tailwind CSS, Vue.js, MySQL, Docker')
            ->call('saveTechStack')
            ->assertHasErrors(['techStack']);

        // Mengisi role/prospek karir -> ditolak
        Livewire::actingAs($admin)
            ->test(SiswaRplManager::class)
            ->call('openTechStackModal', $siswa->id)
            ->set('techStack', 'PHP, Web Development')
            ->call('saveTechStack')
            ->assertHasErrors(['techStack']);

        // Maksimal 5 tech stack valid -> berhasil dan tidak menghapus verified_tags dari admin
        Livewire::actingAs($admin)
            ->test(SiswaRplManager::class)
            ->call('openTechStackModal', $siswa->id)
            ->set('techStack', 'PHP, Laravel, Tailwind CSS, Vue.js, MySQL')
            ->call('saveTechStack')
            ->assertHasNoErrors();

        $fresh = $siswa->fresh();
        $this->assertEquals(['PHP', 'Laravel', 'Tailwind CSS', 'Vue.js', 'MySQL'], $fresh->keahlian_list);
        $this->assertEquals(['Web Development'], $fresh->verified_tags_list);

        // Siswa tidak bisa mengubah tech stack lewat form profil
        $this->actingAs($siswa);

        Livewire::test(ProfilPublikEdit::class)
            ->set('bio', 'Bio baru.')
            ->call('saveBiodata')
            ->assertHasNoErrors();

        $this->assertEquals(['PHP', 'Laravel', 'Tailwind CSS', 'Vue.js', 'MySQL'], $siswa->fresh()->keahlian_list);
    }

    public function test_verified_tag_admin_tampil_berbeda_di_profil_publik_dan_dashboard(): void
    {
        $siswa = $this->makeSiswa([
            'username' => 'ahmad-verified',
            'keahlian' => 'Laravel, Figma',
            'verified_tags' => 'Web Development',
        ]);

        $this->get('/profil/ahmad-verified')
            ->assertOk()
            ->assertSee('Role Terverifikasi')
            ->assertSee('Web Development')
            ->assertSee('Verified')
            ->assertSee('Laravel')
            ->assertSee('Figma');

        $this->actingAs($siswa);

        Livewire::test(ProfilDashboard::class)
            ->assertSee('Web Development')
            ->assertSee('Verified')
            ->assertSee('Laravel')
            ->assertSee('Figma');
    }
}
