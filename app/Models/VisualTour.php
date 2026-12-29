<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisualTour extends Model
{
    protected $fillable = ['nama_tempat', 'gambar', 'url', 'urutan', 'status', 'scene_awal_id'];

    public function scenes(): HasMany
    {
        return $this->hasMany(TourScene::class);
    }
}
