<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitProduksiPaket extends Model
{
    protected $fillable = [
        'nama',
        'harga',
        'halaman',
        'waktu',
        'disk',
        'email',
        'subdomain',
        'database',
        'setup',
        'highlight',
        'order',
        'is_active',
    ];

    protected $casts = [
        'harga' => 'integer',
        'halaman' => 'integer',
        'waktu' => 'integer',
        'email' => 'integer',
        'subdomain' => 'integer',
        'database' => 'integer',
        'setup' => 'integer',
        'highlight' => 'boolean',
        'order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Scope: only packages visible on the public page.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: order packages by manual order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('id');
    }

    /**
     * Default package data used as fallback when the table has no rows yet.
     */
    public static function defaults(): array
    {
        return [
            ['nama' => 'UMKM', 'harga' => 499000, 'halaman' => 3, 'waktu' => 7, 'disk' => '1 GB', 'email' => 2, 'subdomain' => 3, 'database' => 3, 'setup' => 99000, 'highlight' => false],
            ['nama' => 'Basic', 'harga' => 750000, 'halaman' => 5, 'waktu' => 14, 'disk' => '1 GB', 'email' => 2, 'subdomain' => 3, 'database' => 3, 'setup' => 99000, 'highlight' => false],
            ['nama' => 'Pro', 'harga' => 1500000, 'halaman' => 10, 'waktu' => 21, 'disk' => '5 GB', 'email' => 7, 'subdomain' => 5, 'database' => 5, 'setup' => 198000, 'highlight' => true],
            ['nama' => 'Business', 'harga' => 2250000, 'halaman' => 15, 'waktu' => 30, 'disk' => '10 GB', 'email' => 20, 'subdomain' => 7, 'database' => 7, 'setup' => 297000, 'highlight' => false],
        ];
    }
}
