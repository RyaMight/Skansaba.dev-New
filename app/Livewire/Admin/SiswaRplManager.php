<?php

namespace App\Livewire\Admin;

use App\Livewire\KaryaSiswaVerifikasi;
use App\Models\LoginAudit;
use App\Models\ModerationLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Manajemen Akun Siswa')]
class SiswaRplManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterJurusan = '';

    public string $filterKelas = '';

    public string $filterKeahlian = '';

    public string $filterStatus = '';

    public string $filterModerator = '';

    /**
     * Pilihan checkbox aksi massal (aktivasi/nonaktifkan beberapa akun sekaligus).
     *
     * @var list<int|string>
     */
    public array $selectedStudentIds = [];

    public bool $selectPage = false;

    // Modal state: Detail Siswa
    public ?int $viewingStudentId = null;

    // Modal state: Atur Tag Keahlian
    public ?int $editingTagStudentId = null;

    public ?string $selectedKeahlian = null;

    // Modal state: Atur Tech Stack (admin, guru, moderator)
    public ?int $editingTechStudentId = null;

    public string $techStack = '';

    // Modal state: Reset Password Siswa (admin, guru)
    public ?int $resetPasswordStudentId = null;

    public string $resetPassword = '';

    public bool $showResetPasswordPlain = false;

    // Modal state: Tambah Akun Siswa Baru (Role strictly 'siswa', semua jurusan SMKN 1 Bantul)
    public bool $showCreateModal = false;

    public string $name = '';

    public string $nisn = '';

    public string $tingkat = 'X';

    public string $jurusan = 'RPL';

    public string $rombel = '1';

    public string $kelas = 'X RPL 1';

    public string $email = '';

    public string $password = '';

    public bool $showCreatePasswordPlain = false;

    public string $status = 'inactive';

    public ?string $verified_tag = null;

    public function mount(): void
    {
        if (! Auth::user()?->canManageTechStack()) {
            abort(403);
        }
    }

    public function updatingSearch(): void
    {
        $this->clearSelection();
        $this->resetPage();
    }

    public function updatingFilterJurusan(): void
    {
        $this->filterKelas = '';
        $this->clearSelection();
        $this->resetPage();
    }

    public function updatingFilterKelas(): void
    {
        $this->clearSelection();
        $this->resetPage();
    }

    public function updatingFilterKeahlian(): void
    {
        $this->clearSelection();
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->clearSelection();
        $this->resetPage();
    }

    public function updatingFilterModerator(): void
    {
        $this->clearSelection();
        $this->resetPage();
    }

    public function clearSelection(): void
    {
        $this->selectedStudentIds = [];
        $this->selectPage = false;
    }

    public function toggleSelectPage(array $visibleIds): void
    {
        $this->ensureCanManageStudentAccounts();

        $normalized = array_values(array_unique(array_map('intval', $visibleIds)));

        if ($this->selectPage) {
            $this->selectedStudentIds = $normalized;
        } else {
            $this->selectedStudentIds = [];
        }
    }

    public function updatedSelectedStudentIds(): void
    {
        $this->selectedStudentIds = array_values(array_unique(array_map('intval', $this->selectedStudentIds)));
        if (count($this->selectedStudentIds) === 0) {
            $this->selectPage = false;
        }
    }

    /**
     * Aktifkan atau nonaktifkan beberapa akun siswa terpilih sekaligus.
     */
    public function bulkSetStatus(string $targetStatus): void
    {
        $this->ensureCanManageStudentAccounts();

        if (! in_array($targetStatus, ['active', 'inactive'], true)) {
            return;
        }

        $ids = array_values(array_unique(array_map('intval', $this->selectedStudentIds)));
        if (count($ids) === 0) {
            return;
        }

        $isAdmin = Auth::user()?->isAdmin() ?? false;
        $students = User::where('role', 'siswa')
            ->whereIn('id', $ids)
            ->get();

        $updatedCount = 0;
        foreach ($students as $student) {
            if ($student->isModerator() && ! $isAdmin) {
                continue;
            }

            if ($student->status === $targetStatus) {
                continue;
            }

            $student->update(['status' => $targetStatus]);

            if ($targetStatus === 'inactive') {
                $student->terminateActiveSessions();
            } else {
                $this->clearStudentLoginLocks($student);
            }

            $updatedCount++;
        }

        if ($updatedCount > 0) {
            ModerationLog::record(
                actorId: Auth::id(),
                action: $targetStatus === 'active' ? 'account.bulk_activated' : 'account.bulk_deactivated',
                description: $targetStatus === 'active'
                    ? "Aktivasi massal terhadap {$updatedCount} akun siswa."
                    : "Penonaktifan massal terhadap {$updatedCount} akun siswa.",
            );

            $label = $targetStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';
            session()->flash('message', "{$updatedCount} akun siswa berhasil {$label}.");
        } else {
            session()->flash('message', 'Tidak ada perubahan status pada akun yang dipilih.');
        }

        $this->clearSelection();
    }

    public function updatedTingkat(): void
    {
        $this->syncComposedKelas();
    }

    public function updatedJurusan(): void
    {
        $this->syncComposedKelas();
    }

    public function updatedRombel(): void
    {
        $this->syncComposedKelas();
    }

    protected function syncComposedKelas(): void
    {
        $parts = array_filter([
            trim($this->tingkat),
            trim($this->jurusan),
            trim($this->rombel),
        ], fn (string $v): bool => $v !== '');

        $this->kelas = implode(' ', $parts);
    }

    // --- Detail Modal ---
    public function openViewModal(int $id): void
    {
        $this->viewingStudentId = $id;
    }

    public function closeViewModal(): void
    {
        $this->viewingStudentId = null;
    }

    // --- Tag Keahlian Modal & Actions ---
    public function openTagModal(int $id): void
    {
        $this->ensureCanManageStudentAccounts();

        $this->editingTagStudentId = $id;
    }

    public function closeTagModal(): void
    {
        $this->editingTagStudentId = null;
    }

    public function giveTag(int $studentId, string $tag): void
    {
        $this->ensureCanManageStudentAccounts();

        $student = User::where('role', 'siswa')->findOrFail($studentId);
        if ($student->giveTag($tag)) {
            session()->flash('message', "Tag \"{$tag}\" berhasil diberikan ke {$student->name}.");
        }
    }

    public function revokeTag(int $studentId, string $tag): void
    {
        $this->ensureCanManageStudentAccounts();

        $student = User::where('role', 'siswa')->findOrFail($studentId);
        if ($student->revokeTag($tag)) {
            session()->flash('message', "Tag \"{$tag}\" berhasil dicabut dari {$student->name}.");
        }
    }

    // --- Tech Stack Modal & Actions (admin, guru, moderator) ---
    public function openTechStackModal(int $id): void
    {
        if (! Auth::user()?->canManageTechStack()) {
            abort(403);
        }

        $student = User::where('role', 'siswa')->findOrFail($id);

        $this->editingTechStudentId = $student->id;
        $this->techStack = $student->keahlian ?? '';
    }

    public function closeTechStackModal(): void
    {
        $this->editingTechStudentId = null;
        $this->techStack = '';
        $this->resetErrorBag('techStack');
    }

    public function addTechStackPreset(string $tag): void
    {
        if (! Auth::user()?->canManageTechStack()) {
            abort(403);
        }

        $items = User::parseCommaList($this->techStack);
        if (count($items) >= User::MAX_TECH_STACK) {
            return;
        }

        $exists = collect($items)->contains(fn (string $item) => mb_strtolower($item) === mb_strtolower($tag));
        if (! $exists) {
            $items[] = $tag;
            $this->techStack = implode(', ', $items);
        }
    }

    public function saveTechStack(): void
    {
        if (! Auth::user()?->canManageTechStack()) {
            abort(403);
        }

        $this->validate([
            'techStack' => ['nullable', 'string', 'max:255', User::techStackValidationRule()],
        ]);

        $student = User::where('role', 'siswa')->findOrFail($this->editingTechStudentId);
        $student->update(['keahlian' => User::normalizeTechStack($this->techStack)]);

        session()->flash('message', "Tech stack {$student->name} berhasil diperbarui.");
        $this->closeTechStackModal();
    }

    // --- Reset Password Siswa (Pemulihan Lupa Password oleh Admin/Guru) ---
    public function openResetPasswordModal(int $id): void
    {
        $this->ensureCanManageStudentAccounts();

        $student = User::where('role', 'siswa')->findOrFail($id);
        if ($student->isModerator() && ! Auth::user()?->isAdmin()) {
            abort(403, 'Password akun moderator hanya dapat direset oleh administrator.');
        }

        $this->resetPasswordStudentId = $student->id;
        $this->resetPassword = '';
        $this->showResetPasswordPlain = true;
        $this->resetErrorBag('resetPassword');
    }

    public function closeResetPasswordModal(): void
    {
        $this->resetPasswordStudentId = null;
        $this->resetPassword = '';
        $this->showResetPasswordPlain = false;
        $this->resetErrorBag('resetPassword');
    }

    public function generateResetPassword(): void
    {
        $this->ensureCanManageStudentAccounts();
        $this->resetPassword = Str::password(10, symbols: false);
        $this->showResetPasswordPlain = true;
    }

    public function resetStudentPassword(): void
    {
        $this->ensureCanManageStudentAccounts();

        $this->validate([
            'resetPassword' => ['required', 'string', 'min:8', 'max:128'],
        ], [
            'resetPassword.required' => 'Password baru wajib diisi.',
            'resetPassword.min' => 'Password baru minimal 8 karakter.',
            'resetPassword.max' => 'Password baru maksimal 128 karakter.',
        ]);

        $student = User::where('role', 'siswa')->findOrFail($this->resetPasswordStudentId);
        if ($student->isModerator() && ! Auth::user()?->isAdmin()) {
            abort(403, 'Password akun moderator hanya dapat direset oleh administrator.');
        }

        $student->update([
            'password' => Hash::make($this->resetPassword),
            'must_change_password' => true,
        ]);

        // Putus sesi lama dan buka blokir login gagal sementara
        $student->terminateActiveSessions();
        $this->clearStudentLoginLocks($student);

        ModerationLog::record(
            actorId: Auth::id(),
            action: 'password.reset',
            description: "Admin/Guru mereset password akun siswa {$student->name} (NIS: {$student->nisn}).",
            targetUserId: $student->id
        );

        session()->flash('message', "Password akun {$student->name} berhasil direset dan sesi lama telah diputus. Siswa wajib mengganti password setelah login.");
        $this->closeResetPasswordModal();
    }

    protected function ensureCanManageStudentAccounts(): void
    {
        if (! Auth::user()?->canManageStudentAccounts()) {
            abort(403, 'Hanya admin atau guru yang dapat mengelola akun siswa.');
        }
    }

    protected function ensureCanToggleStudentStatus(): void
    {
        if (! Auth::user()?->canToggleStudentStatus()) {
            abort(403, 'Hanya admin, guru, atau moderator yang dapat mengubah status aktivasi akun siswa.');
        }
    }

    // --- Status Moderator (hanya Admin) ---
    public function grantModerator(int $studentId): void
    {
        $this->ensureAdminCanManageModerator();

        $student = User::where('role', 'siswa')->findOrFail($studentId);

        if ($student->is_moderator) {
            return;
        }

        $student->update(['is_moderator' => true]);

        ModerationLog::record(
            actorId: Auth::id(),
            action: 'moderator.granted',
            description: "Status moderator diberikan kepada {$student->name}.",
            targetUserId: $student->id
        );

        session()->flash('message', "{$student->name} sekarang menjadi moderator siswa.");
    }

    public function revokeModerator(int $studentId): void
    {
        $this->ensureAdminCanManageModerator();

        $student = User::where('role', 'siswa')->findOrFail($studentId);

        if (! $student->is_moderator) {
            return;
        }

        $student->update(['is_moderator' => false]);

        ModerationLog::record(
            actorId: Auth::id(),
            action: 'moderator.revoked',
            description: "Status moderator dicabut dari {$student->name}.",
            targetUserId: $student->id
        );

        session()->flash('message', "Status moderator {$student->name} telah dicabut.");
    }

    protected function ensureAdminCanManageModerator(): void
    {
        if (! Auth::user()?->isAdmin()) {
            abort(403, 'Hanya administrator yang dapat mengatur status moderator.');
        }
    }

    // --- Tambah Akun Siswa SMKN 1 Bantul (Semua Jurusan) ---
    public function openCreateModal(): void
    {
        $this->ensureCanManageStudentAccounts();

        $this->reset(['name', 'nisn', 'email', 'password', 'verified_tag', 'showCreatePasswordPlain']);
        $this->tingkat = 'X';
        $this->jurusan = 'RPL';
        $this->rombel = '1';
        $this->syncComposedKelas();
        $this->status = 'inactive';
        $this->resetErrorBag();
        $this->showCreateModal = true;
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
        $this->reset(['name', 'nisn', 'email', 'password', 'verified_tag', 'showCreatePasswordPlain']);
        $this->tingkat = 'X';
        $this->jurusan = 'RPL';
        $this->rombel = '1';
        $this->syncComposedKelas();
        $this->status = 'inactive';
        $this->resetErrorBag();
    }

    public function generateCreatePassword(): void
    {
        $this->ensureCanManageStudentAccounts();
        $this->password = Str::password(10, symbols: false);
        $this->showCreatePasswordPlain = true;
    }

    public function createStudent(): void
    {
        $this->ensureCanManageStudentAccounts();

        $this->nisn = trim($this->nisn);
        $this->email = trim($this->email);
        $this->kelas = preg_replace('/\s+/', ' ', trim($this->kelas));
        $resolvedJurusan = strtoupper(trim($this->jurusan)) ?: (User::extractJurusanFromKelas($this->kelas) ?? 'RPL');

        $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'nisn' => ['required', 'string', 'regex:/^\d{4,20}$/', 'unique:users,nisn'],
            'jurusan' => ['required', 'string', 'max:20'],
            'kelas' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:128'],
            'status' => ['required', 'in:active,inactive'],
            'verified_tag' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama lengkap siswa wajib diisi.',
            'nisn.required' => 'NIS wajib diisi karena siswa login menggunakan NIS.',
            'nisn.regex' => 'NIS harus berupa angka (4 sampai 20 digit).',
            'nisn.unique' => 'NIS sudah terdaftar pada akun lain.',
            'jurusan.required' => 'Jurusan wajib dipilih.',
            'kelas.required' => 'Kelas wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password awal wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        // Auto-generate username dasar dari nama
        $baseUsername = Str::slug($this->name) ?: 'siswa-'.$this->nisn;
        $username = $baseUsername;
        $i = 1;
        while (User::withTrashed()->where('username', $username)->exists()) {
            $username = $baseUsername.'-'.$i++;
        }

        $user = User::create([
            'name' => trim($this->name),
            'nisn' => $this->nisn,
            'kelas' => $this->kelas,
            'jurusan' => $resolvedJurusan,
            'username' => $username,
            'email' => $this->email !== '' ? mb_strtolower($this->email) : null,
            'password' => Hash::make($this->password),
            'must_change_password' => true,
            'role' => 'siswa',
            'status' => $this->status,
            'verified_tags' => $this->verified_tag ?: null,
        ]);

        ModerationLog::record(
            actorId: Auth::id(),
            action: 'account.created',
            description: "Akun siswa {$user->name} ({$user->kelas}, NIS: {$user->nisn}) ditambahkan dengan status {$user->status}.",
            targetUserId: $user->id
        );

        session()->flash('message', "Akun siswa \"{$user->name}\" ({$user->kelas}) berhasil ditambahkan.");
        $this->closeCreateModal();
    }

    /**
     * Toggle status aktivasi akun siswa (Aktif <-> Nonaktif).
     * Nonaktif: memutus sesi login & memblokir akses edit, namun profil tetap tampil di publik.
     * Moderator boleh mengubah status siswa lain, tetapi tidak akun sendiri atau sesama moderator.
     */
    public function toggleStatus(int $id): void
    {
        $this->ensureCanToggleStudentStatus();

        $actor = Auth::user();
        $student = User::where('role', 'siswa')->findOrFail($id);

        if ($student->id === $actor->id) {
            abort(403, 'Anda tidak dapat mengubah status aktivasi akun sendiri.');
        }

        if ($student->isModerator() && ! $actor->isAdmin()) {
            abort(403, 'Akun moderator hanya dapat dinonaktifkan atau diaktifkan oleh administrator.');
        }

        $newStatus = $student->status === 'active' ? 'inactive' : 'active';
        $student->update(['status' => $newStatus]);

        if ($newStatus === 'inactive') {
            $student->terminateActiveSessions();

            ModerationLog::record(
                actorId: Auth::id(),
                action: 'account.deactivated',
                description: "Aktivasi akun siswa {$student->name} (NIS: {$student->nisn}) dinonaktifkan.",
                targetUserId: $student->id
            );

            session()->flash('message', "Akun {$student->name} telah dinonaktifkan. Siswa tidak dapat login maupun mengedit, namun profil tetap terlihat di publik.");
        } else {
            $this->clearStudentLoginLocks($student);

            ModerationLog::record(
                actorId: Auth::id(),
                action: 'account.activated',
                description: "Akun siswa {$student->name} (NIS: {$student->nisn}) diaktifkan.",
                targetUserId: $student->id
            );

            session()->flash('message', "Akun {$student->name} telah diaktifkan dan kini dapat digunakan untuk login dengan NIS.");
        }
    }

    protected function clearStudentLoginLocks(User $student): void
    {
        $identifiers = array_values(array_filter([
            $student->nisn,
            $student->email,
        ]));

        if (count($identifiers) > 0) {
            LoginAudit::failed()
                ->whereIn('email', $identifiers)
                ->delete();
        }
    }

    public function render()
    {
        $students = User::query()
            ->where('role', 'siswa')
            ->withCount([
                'karyaSiswas as total_karya',
                'karyaSiswas as published_karya' => fn ($q) => $q->where('status', 'published'),
                'karyaSiswas as pending_karya' => fn ($q) => $q->where('status', 'review'),
            ])
            ->when($this->search, function ($q) {
                $like = '%'.trim($this->search).'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('nisn', 'like', $like)
                        ->orWhere('username', 'like', $like)
                        ->orWhere('kelas', 'like', $like)
                        ->orWhere('jurusan', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->when($this->filterJurusan, fn ($q) => $q->where('jurusan', $this->filterJurusan))
            ->when($this->filterKelas, fn ($q) => $q->where('kelas', $this->filterKelas))
            ->when($this->filterKeahlian, fn ($q) => $q->where('verified_tags', 'like', '%'.$this->filterKeahlian.'%'))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterModerator === 'yes', fn ($q) => $q->where('is_moderator', true))
            ->when($this->filterModerator === 'no', fn ($q) => $q->where('is_moderator', false))
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderBy('jurusan')
            ->orderBy('kelas')
            ->orderBy('name')
            ->paginate(15);

        $availableKelas = User::query()
            ->where('role', 'siswa')
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->when($this->filterJurusan, fn ($q) => $q->where('jurusan', $this->filterJurusan))
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $activationStats = [
            'total' => User::where('role', 'siswa')->count(),
            'active' => User::where('role', 'siswa')->where('status', 'active')->count(),
            'inactive' => User::where('role', 'siswa')->where('status', 'inactive')->count(),
        ];

        $viewingStudent = $this->viewingStudentId
            ? User::with(['karyaSiswas' => fn ($q) => $q->latest()])->find($this->viewingStudentId)
            : null;

        $resetPasswordStudent = $this->resetPasswordStudentId
            ? User::where('role', 'siswa')->find($this->resetPasswordStudentId)
            : null;

        return view('livewire.admin.siswa-rpl-manager', [
            'students' => $students,
            'availableKelas' => $availableKelas,
            'jurusanMap' => User::JURUSAN_MAP,
            'tingkatOptions' => User::TINGKAT_OPTIONS,
            'activationStats' => $activationStats,
            'tagPresets' => KaryaSiswaVerifikasi::TAG_PRESETS,
            'viewingStudent' => $viewingStudent,
            'resetPasswordStudent' => $resetPasswordStudent,
            'canManageModerator' => Auth::user()?->isAdmin() ?? false,
            'canManageAccounts' => Auth::user()?->canManageStudentAccounts() ?? false,
            'canToggleStatus' => Auth::user()?->canToggleStudentStatus() ?? false,
        ]);
    }
}
