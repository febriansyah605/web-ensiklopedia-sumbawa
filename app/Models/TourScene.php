<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourScene extends Model
{
    protected $fillable = ['visual_tour_id', 'nama', 'gambar'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(VisualTour::class, 'visual_tour_id');
    }

    public function hotspots(): HasMany
    {
        return $this->hasMany(TourHotspot::class, 'scene_id');
    }
}
