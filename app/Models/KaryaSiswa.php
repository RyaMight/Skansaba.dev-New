<?php

namespace App\Models;

use App\Services\MarkdownService;
use App\Traits\HasContentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class KaryaSiswa extends Model
{
    use HasContentStatus, SoftDeletes;

    public const TIPE_PERSONAL = 'personal';

    public const TIPE_TEAM = 'team';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'deskripsi_singkat',
        'kategori',
        'tipe_karya',
        'nama_tim',
        'peran_pembuat',
        'teknologi',
        'nama_siswa',
        'kelas',
        'tahun',
        'gambar',
        'url_demo',
        'url_repo',
        'video_path',
        'bukti',
        'screenshots',
        'tags',
        'catatan_admin',
        'status',
        'published_at',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'bukti' => 'array',
        'screenshots' => 'array',
        'tags' => 'array',
        'published_at' => 'datetime',
        'teknologi' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(KaryaLike::class, 'karya_siswa_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'karya_siswa_members', 'karya_siswa_id', 'user_id')
            ->withPivot(['peran', 'urutan'])
            ->withTimestamps()
            ->orderBy('karya_siswa_members.urutan');
    }

    public function isTeam(): bool
    {
        return $this->tipe_karya === self::TIPE_TEAM;
    }

    public function hasContributor(?int $userId): bool
    {
        if (! $userId) {
            return false;
        }

        if ($this->user_id === $userId) {
            return true;
        }

        if ($this->relationLoaded('members')) {
            return $this->members->contains('id', $userId);
        }

        return $this->members()->where('users.id', $userId)->exists();
    }

    public function contributorsCount(): int
    {
        if (! $this->isTeam()) {
            return 1;
        }

        $memberCount = $this->members_count ?? ($this->relationLoaded('members') ? $this->members->count() : $this->members()->count());

        return 1 + (int) $memberCount;
    }

    public function scopeForContributor(Builder $query, int $userId): Builder
    {
        return $query->where(function (Builder $q) use ($userId): void {
            $q->where('user_id', $userId)
                ->orWhereHas('members', fn (Builder $m) => $m->where('users.id', $userId));
        });
    }

    /**
     * Get rendered HTML from markdown description
     * MANDATORY: Use MarkdownService for safe server-side rendering
     * Pakai parseReadme: siswa boleh menyisipkan HTML GitHub-style (<img> typing SVG dll),
     * output tetap disanitasi (img http/https only, tanpa script/event handler).
     */
    public function getDeskripsiHtmlAttribute()
    {
        return app(MarkdownService::class)->parseReadme($this->deskripsi);
    }

    /**
     * Get excerpt from description (first 150 chars)
     */
    public function getDeskripsiExcerptAttribute()
    {
        if (! $this->deskripsi) {
            return '';
        }
        // Strip markdown syntax and get first 150 chars
        $text = strip_tags($this->deskripsi);

        return strlen($text) > 150 ? substr($text, 0, 150).'...' : $text;
    }

    /**
     * Get thumbnail URL from image path
     */
    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return Storage::url($this->gambar);
        }

        return null;
    }

    /**
     * Get public URL for the uploaded demo video
     */
    public function getVideoUrlAttribute()
    {
        if ($this->video_path) {
            return Storage::url($this->video_path);
        }

        return null;
    }
}
