<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artikel extends Model
{
    protected $fillable = ['kategori_id', 'user_id', 'judul', 'slug', 'gambar', 'isi', 'sumber', 'status', 'tayang_pada'];

    protected $casts = ['tayang_pada' => 'datetime'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }

    public function scopeTerbit(Builder $q): Builder
    {
        return $q->where('status', 'terbit')->orderByDesc('tayang_pada');
    }
}
