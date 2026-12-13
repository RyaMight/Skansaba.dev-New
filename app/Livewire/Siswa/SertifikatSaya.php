<?php

namespace App\Livewire\Siswa;

use App\Models\SertifikatSiswa;
use App\Services\ImageService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
#[Title('Sertifikat Saya - CMS Jurusan RPL')]
class SertifikatSaya extends Component
{
    use WithFileUploads;

    public string $filterStatus = 'all';

    // Modal form state
    public bool $showFormModal = false;

    public ?int $editingId = null;

    public string $editingStatus = '';

    public string $judul = '';

    public string $penerbit = '';

    public string $tanggal_terbit = '';

    public string $tanggal_kedaluwarsa = '';

    public string $nomor_kredensial = '';

    public string $url_kredensial = '';

    public string $deskripsi = '';

    public $file = null;

    public ?string $existingFileUrl = null;

    public ?string $existingFileType = null;

    // Preview & delete modals
    public ?int $previewId = null;

    public ?int $deletingId = null;

    public function mount(): void
    {
        abort_unless(Auth::user()?->isSiswa(), 403);
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $sertifikat = $this->findOwnedOrFail($id);

        $this->resetForm();
        $this->editingId = $sertifikat->id;
        $this->editingStatus = $sertifikat->status;
        $this->judul = $sertifikat->judul;
        $this->penerbit = $sertifikat->penerbit;
        $this->tanggal_terbit = $sertifikat->tanggal_terbit?->format('Y-m-d') ?? '';
        $this->tanggal_kedaluwarsa = $sertifikat->tanggal_kedaluwarsa?->format('Y-m-d') ?? '';
        $this->nomor_kredensial = $sertifikat->nomor_kredensial ?? '';
        $this->url_kredensial = $sertifikat->url_kredensial ?? '';
        $this->deskripsi = $sertifikat->deskripsi ?? '';
        $this->existingFileUrl = $sertifikat->file_url;
        $this->existingFileType = $sertifikat->file_type;
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    public function save(bool $submitForReview = true): void
    {
        $this->judul = trim($this->judul);
        $this->penerbit = trim($this->penerbit);
        $this->nomor_kredensial = trim($this->nomor_kredensial);
        $this->deskripsi = trim($this->deskripsi);
        $this->url_kredensial = trim($this->url_kredensial);

        if ($this->url_kredensial !== '') {
            if (preg_match('/^(javascript|data|vbscript):/i', $this->url_kredensial)) {
                $this->addError('url_kredensial', 'Format tautan kredensial tidak diizinkan.');

                return;
            }
            if (! preg_match('/^https?:\/\//i', $this->url_kredensial)) {
                $this->url_kredensial = 'https://'.ltrim($this->url_kredensial, '/');
            }
        }

        $fileRules = $this->editingId
            ? 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|mimetypes:image/jpeg,image/png,image/webp,application/pdf|max:5120'
            : 'required|file|mimes:jpg,jpeg,png,webp,pdf|mimetypes:image/jpeg,image/png,image/webp,application/pdf|max:5120';

        $this->validate([
            'judul' => 'required|string|max:160',
            'penerbit' => 'required|string|max:120',
            'tanggal_terbit' => 'required|date|before_or_equal:today',
            'tanggal_kedaluwarsa' => 'nullable|date|after_or_equal:tanggal_terbit',
            'nomor_kredensial' => 'nullable|string|max:100',
            'url_kredensial' => 'nullable|url|max:500',
            'deskripsi' => 'nullable|string|max:500',
            'file' => $fileRules,
        ], [
            'judul.required' => 'Nama sertifikat wajib diisi.',
            'judul.max' => 'Nama sertifikat maksimal 160 karakter.',
            'penerbit.required' => 'Lembaga penerbit wajib diisi.',
            'penerbit.max' => 'Lembaga penerbit maksimal 120 karakter.',
            'tanggal_terbit.required' => 'Tanggal terbit wajib diisi.',
            'tanggal_terbit.before_or_equal' => 'Tanggal terbit tidak boleh melebihi hari ini.',
            'tanggal_kedaluwarsa.after_or_equal' => 'Tanggal kedaluwarsa harus sama atau setelah tanggal terbit.',
            'url_kredensial.url' => 'Masukkan URL kredensial yang valid (contoh: https://dicoding.com/certificates/...).',
            'file.required' => 'File sertifikat (gambar atau PDF) wajib diunggah.',
            'file.mimes' => 'File sertifikat harus berupa gambar (JPG, PNG, WebP) atau PDF.',
            'file.mimetypes' => 'File sertifikat harus berupa gambar (JPG, PNG, WebP) atau PDF.',
            'file.max' => 'Ukuran file sertifikat maksimal 5 MB.',
        ]);

        $sertifikat = $this->editingId
            ? $this->findOwnedOrFail($this->editingId)
            : new SertifikatSiswa(['user_id' => Auth::id()]);

        $oldFilePath = $sertifikat->file_path;
        $newFilePath = null;
        $newFileType = $sertifikat->file_type;

        if ($this->file) {
            $stored = $this->storeUploadedFile();
            if (! $stored) {
                $this->addError('file', 'Gagal memproses file sertifikat. Pastikan file tidak rusak.');

                return;
            }
            [$newFilePath, $newFileType] = $stored;
        }

        $targetStatus = $submitForReview
            ? SertifikatSiswa::STATUS_REVIEW
            : SertifikatSiswa::STATUS_DRAFT;

        $sertifikat->fill([
            'judul' => $this->judul,
            'penerbit' => $this->penerbit,
            'tanggal_terbit' => $this->tanggal_terbit,
            'tanggal_kedaluwarsa' => $this->tanggal_kedaluwarsa !== '' ? $this->tanggal_kedaluwarsa : null,
            'nomor_kredensial' => $this->nomor_kredensial !== '' ? $this->nomor_kredensial : null,
            'url_kredensial' => $this->url_kredensial !== '' ? $this->url_kredensial : null,
            'deskripsi' => $this->deskripsi !== '' ? $this->deskripsi : null,
            'status' => $targetStatus,
            // Setiap pengajuan ulang atau edit membersihkan catatan penolakan & status publikasi lama.
            'catatan_admin' => $submitForReview ? null : $sertifikat->catatan_admin,
            'published_at' => null,
            'verified_by' => null,
        ]);

        if ($newFilePath) {
            $sertifikat->file_path = $newFilePath;
            $sertifikat->file_type = $newFileType;
        }

        $sertifikat->save();

        if ($newFilePath && $oldFilePath && $oldFilePath !== $newFilePath) {
            Storage::disk('public')->delete($oldFilePath);
        }

        session()->flash(
            'message',
            $submitForReview
                ? 'Sertifikat berhasil disimpan dan diajukan untuk verifikasi.'
                : 'Sertifikat berhasil disimpan sebagai draft.'
        );

        $this->closeFormModal();
        $this->dispatch('sertifikat-updated');
    }

    public function submitForReview(int $id): void
    {
        $sertifikat = $this->findOwnedOrFail($id);

        if ($sertifikat->status !== SertifikatSiswa::STATUS_DRAFT) {
            return;
        }

        $sertifikat->update([
            'status' => SertifikatSiswa::STATUS_REVIEW,
            'catatan_admin' => null,
            'published_at' => null,
            'verified_by' => null,
        ]);

        session()->flash('message', "Sertifikat \"{$sertifikat->judul}\" berhasil diajukan untuk verifikasi.");
        $this->dispatch('sertifikat-updated');
    }

    public function openPreviewModal(int $id): void
    {
        $this->findOwnedOrFail($id);
        $this->previewId = $id;
    }

    public function closePreviewModal(): void
    {
        $this->previewId = null;
    }

    public function openDeleteModal(int $id): void
    {
        $this->findOwnedOrFail($id);
        $this->deletingId = $id;
    }

    public function closeDeleteModal(): void
    {
        $this->deletingId = null;
    }

    public function confirmDelete(): void
    {
        if (! $this->deletingId) {
            return;
        }

        $sertifikat = $this->findOwnedOrFail($this->deletingId);
        $filePath = $sertifikat->file_path;
        $judul = $sertifikat->judul;

        $sertifikat->delete();

        if ($filePath) {
            Storage::disk('public')->delete($filePath);
        }

        session()->flash('message', "Sertifikat \"{$judul}\" berhasil dihapus.");
        $this->closeDeleteModal();
        $this->dispatch('sertifikat-updated');
    }

    /**
     * @return array{0: string, 1: string}|null
     */
    protected function storeUploadedFile(): ?array
    {
        $mime = strtolower((string) $this->file->getMimeType());
        $ext = strtolower((string) $this->file->getClientOriginalExtension());

        if ($mime === 'application/pdf' || $ext === 'pdf') {
            $path = $this->file->store('sertifikat-siswa', 'public');

            return $path ? [$path, SertifikatSiswa::FILE_TYPE_PDF] : null;
        }

        $path = app(ImageService::class)->processAndStore($this->file, 'sertifikat-siswa');

        return $path ? [$path, SertifikatSiswa::FILE_TYPE_IMAGE] : null;
    }

    protected function findOwnedOrFail(int $id): SertifikatSiswa
    {
        $sertifikat = SertifikatSiswa::findOrFail($id);
        abort_unless($sertifikat->user_id === Auth::id(), 403);

        return $sertifikat;
    }

    protected function resetForm(): void
    {
        $this->reset([
            'editingId',
            'editingStatus',
            'judul',
            'penerbit',
            'tanggal_terbit',
            'tanggal_kedaluwarsa',
            'nomor_kredensial',
            'url_kredensial',
            'deskripsi',
            'file',
            'existingFileUrl',
            'existingFileType',
        ]);
        $this->resetValidation();
    }

    public function render(): View
    {
        $userId = Auth::id();
        $allItems = SertifikatSiswa::where('user_id', $userId)
            ->latest('tanggal_terbit')
            ->latest('id')
            ->get();

        $counts = [
            'all' => $allItems->count(),
            'published' => $allItems->where('status', SertifikatSiswa::STATUS_PUBLISHED)->count(),
            'review' => $allItems->where('status', SertifikatSiswa::STATUS_REVIEW)->count(),
            'draft' => $allItems->where('status', SertifikatSiswa::STATUS_DRAFT)->count(),
        ];

        $items = $this->filterStatus === 'all'
            ? $allItems
            : $allItems->where('status', $this->filterStatus)->values();

        $previewItem = $this->previewId
            ? $allItems->firstWhere('id', $this->previewId)
            : null;

        $deletingItem = $this->deletingId
            ? $allItems->firstWhere('id', $this->deletingId)
            : null;

        return view('livewire.siswa.sertifikat-saya', [
            'items' => $items,
            'counts' => $counts,
            'previewItem' => $previewItem,
            'deletingItem' => $deletingItem,
        ]);
    }
}
