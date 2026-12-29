<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kunjungan extends Model
{
    public $timestamps = false;

    protected $fillable = ['kategori_id', 'artikel_id', 'dikunjungi_pada'];

    protected $casts = ['dikunjungi_pada' => 'datetime'];
}
