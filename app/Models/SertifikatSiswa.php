<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class SertifikatSiswa extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_REVIEW = 'review';

    public const STATUS_PUBLISHED = 'published';

    public const FILE_TYPE_IMAGE = 'image';

    public const FILE_TYPE_PDF = 'pdf';

    protected $fillable = [
        'user_id',
        'judul',
        'penerbit',
        'tanggal_terbit',
        'tanggal_kedaluwarsa',
        'nomor_kredensial',
        'url_kredensial',
        'deskripsi',
        'file_path',
        'file_type',
        'status',
        'catatan_admin',
        'verified_by',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'tanggal_kedaluwarsa' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? Storage::url($this->file_path) : null;
    }

    public function isImage(): bool
    {
        return $this->file_type === self::FILE_TYPE_IMAGE;
    }

    public function isPdf(): bool
    {
        return $this->file_type === self::FILE_TYPE_PDF;
    }

    public function isExpired(): bool
    {
        return $this->tanggal_kedaluwarsa !== null && $this->tanggal_kedaluwarsa->isPast();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeInReview(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_REVIEW);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DRAFT);
    }
}
