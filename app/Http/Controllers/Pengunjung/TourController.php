<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\VisualTour;

class TourController extends Controller
{
    public function tampil(VisualTour $tour)
    {
        abort_unless($tour->status === 'terbit', 404);
        $tour->load('scenes');
        $awal = $tour->scenes->firstWhere('id', $tour->scene_awal_id) ?? $tour->scenes->first();
        abort_unless($awal, 404);
        $hot = \App\Models\TourHotspot::whereIn('scene_id', $tour->scenes->pluck('id'))->get()->groupBy('scene_id');

        $scenes = [];
        foreach ($tour->scenes as $s) {
            $scenes['s' . $s->id] = [
                'type' => 'equirectangular',
                'panorama' => asset('storage/' . $s->gambar),
                'title' => $s->nama,
                'hotSpots' => ($hot[$s->id] ?? collect())->filter(fn ($h) => $h->target_scene_id)->map(fn ($h) => [
                    'pitch' => $h->pitch, 'yaw' => $h->yaw, 'type' => 'scene',
                    'sceneId' => 's' . $h->target_scene_id,
                    'text' => optional($tour->scenes->firstWhere('id', $h->target_scene_id))->nama,
                ])->values(),
            ];
        }

        return view('pengunjung.tour', ['tour' => $tour, 'konfig' => [
            'default' => ['firstScene' => 's' . $awal->id, 'sceneFadeDuration' => 900, 'autoLoad' => true,
                'orientationOnByDefault' => true, 'showFullscreenCtrl' => false, 'compass' => false],
            'scenes' => $scenes,
        ]]);
    }
}
