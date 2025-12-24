<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    protected $fillable = [
        'kategori_id',
        'nama_menu',
        'deskripsi',
        'harga',
        'foto_menu',
        'is_active',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

   
    public function getNamaAttribute(): ?string
    {
        return $this->nama_menu;
    }

    public function setNamaAttribute($value): void
    {
        $this->attributes['nama_menu'] = $value;
    }

    public function getGambarAttribute(): ?string
    {
        return $this->foto_menu;
    }

    public function setGambarAttribute($value): void
    {
        $this->attributes['foto_menu'] = $value;
    }

    public function getTersediaAttribute(): bool
    {
        return (bool) $this->is_active;
    }

    public function setTersediaAttribute($value): void
    {
        $this->attributes['is_active'] = (bool) $value;
    }
}
