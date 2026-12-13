<?php

namespace App\Livewire;

use App\Models\ModerationLog;
use App\Models\SertifikatSiswa;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Verifikasi Sertifikat Siswa')]
class SertifikatVerifikasi extends Component
{
    /** @var Collection<int, SertifikatSiswa> */
    public Collection $sertifikatList;

    public ?int $approvingId = null;

    public ?int $previewId = null;

    public ?int $rejectingId = null;

    /** @var array<int, string> */
    public array $rejectNotes = [];

    public function mount(): void
    {
        if (! Auth::user()?->canVerifyKarya()) {
            abort(403);
        }

        $this->loadSertifikat();
    }

    public function loadSertifikat(): void
    {
        $user = Auth::user();

        $query = SertifikatSiswa::with('user')
            ->inReview()
            ->oldest('updated_at');

        // Moderator tidak boleh meninjau sertifikat miliknya sendiri.
        if ($user->isModerator()) {
            $query->where('user_id', '!=', $user->id);
        }

        $this->sertifikatList = $query->get();
    }

    protected function canModerate(SertifikatSiswa $sertifikat): bool
    {
        $user = Auth::user();

        if (! $user?->canVerifyKarya()) {
            return false;
        }

        return ! ($user->isModerator() && $sertifikat->user_id === $user->id);
    }

    protected function flashOwnError(): void
    {
        session()->flash('error', 'Moderator tidak dapat memverifikasi sertifikat miliknya sendiri.');
    }

    public function openPreviewModal(int $id): void
    {
        $this->previewId = $id;
    }

    public function closePreviewModal(): void
    {
        $this->previewId = null;
    }

    public function openApproveModal(int $id): void
    {
        $sertifikat = SertifikatSiswa::find($id);

        if (! $sertifikat || ! $this->canModerate($sertifikat)) {
            $this->flashOwnError();

            return;
        }

        $this->approvingId = $id;
    }

    public function closeApproveModal(): void
    {
        $this->approvingId = null;
    }

    public function confirmApprove(): void
    {
        if (! $this->approvingId) {
            return;
        }

        $sertifikat = SertifikatSiswa::with('user')->findOrFail($this->approvingId);

        if (! $this->canModerate($sertifikat)) {
            $this->flashOwnError();
            $this->closeApproveModal();

            return;
        }

        if ($sertifikat->status !== SertifikatSiswa::STATUS_REVIEW) {
            $this->closeApproveModal();

            return;
        }

        $sertifikat->update([
            'status' => SertifikatSiswa::STATUS_PUBLISHED,
            'published_at' => now(),
            'catatan_admin' => null,
            'verified_by' => Auth::id(),
        ]);

        if (Auth::user()->isModerator()) {
            $siswaName = $sertifikat->user?->name ?? 'Siswa';
            ModerationLog::record(
                actorId: Auth::id(),
                action: 'sertifikat.approved',
                description: "Moderator menyetujui sertifikat \"{$sertifikat->judul}\" milik {$siswaName}.",
                targetUserId: $sertifikat->user_id,
                metadata: ['sertifikat_id' => $sertifikat->id]
            );
        }

        session()->flash('message', "Sertifikat \"{$sertifikat->judul}\" berhasil disetujui dan kini tampil di profil publik siswa.");
        $this->closeApproveModal();
        $this->dispatch('sertifikat-updated');
        $this->loadSertifikat();
    }

    public function openRejectModal(int $id): void
    {
        $sertifikat = SertifikatSiswa::find($id);

        if (! $sertifikat || ! $this->canModerate($sertifikat)) {
            $this->flashOwnError();

            return;
        }

        $this->rejectingId = $id;
        $this->rejectNotes[$id] = $this->rejectNotes[$id] ?? '';
    }

    public function closeRejectModal(): void
    {
        $this->rejectingId = null;
    }

    public function confirmReject(): void
    {
        if (! $this->rejectingId) {
            return;
        }

        $this->validate([
            "rejectNotes.$this->rejectingId" => 'required|string|min:10|max:1000',
        ], [
            "rejectNotes.$this->rejectingId.required" => 'Tuliskan alasan penolakan agar siswa tahu bagian yang harus diperbaiki.',
            "rejectNotes.$this->rejectingId.min" => 'Alasan penolakan minimal 10 karakter.',
        ]);

        $sertifikat = SertifikatSiswa::with('user')->findOrFail($this->rejectingId);

        if (! $this->canModerate($sertifikat)) {
            $this->flashOwnError();
            $this->closeRejectModal();

            return;
        }

        if ($sertifikat->status !== SertifikatSiswa::STATUS_REVIEW) {
            $this->closeRejectModal();

            return;
        }

        $catatan = trim($this->rejectNotes[$this->rejectingId]);

        $sertifikat->update([
            'status' => SertifikatSiswa::STATUS_DRAFT,
            'catatan_admin' => $catatan,
            'published_at' => null,
            'verified_by' => Auth::id(),
        ]);

        if (Auth::user()->isModerator()) {
            $siswaName = $sertifikat->user?->name ?? 'Siswa';
            ModerationLog::record(
                actorId: Auth::id(),
                action: 'sertifikat.rejected',
                description: "Moderator menolak sertifikat \"{$sertifikat->judul}\" milik {$siswaName}.",
                targetUserId: $sertifikat->user_id,
                metadata: ['sertifikat_id' => $sertifikat->id, 'catatan' => $catatan]
            );
        }

        session()->flash('message', "Sertifikat \"{$sertifikat->judul}\" ditolak dan dikembalikan sebagai draft dengan catatan perbaikan.");
        $this->closeRejectModal();
        $this->dispatch('sertifikat-updated');
        $this->loadSertifikat();
    }

    public function render(): View
    {
        $previewItem = $this->previewId
            ? $this->sertifikatList->firstWhere('id', $this->previewId)
            : null;

        $approvingItem = $this->approvingId
            ? $this->sertifikatList->firstWhere('id', $this->approvingId)
            : null;

        $rejectingItem = $this->rejectingId
            ? $this->sertifikatList->firstWhere('id', $this->rejectingId)
            : null;

        return view('livewire.sertifikat-verifikasi', [
            'previewItem' => $previewItem,
            'approvingItem' => $approvingItem,
            'rejectingItem' => $rejectingItem,
        ]);
    }
}
