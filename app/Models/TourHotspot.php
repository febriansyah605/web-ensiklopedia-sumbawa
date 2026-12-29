<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourHotspot extends Model
{
    protected $fillable = ['scene_id', 'target_scene_id', 'yaw', 'pitch'];
}
