<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visual_tours', function (Blueprint $t) {
            $t->string('status', 10)->default('terbit')->after('urutan');
            $t->unsignedBigInteger('scene_awal_id')->nullable()->after('status');
        });
        Schema::create('tour_scenes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('visual_tour_id')->constrained('visual_tours')->cascadeOnDelete();
            $t->string('nama', 150);
            $t->string('gambar');
            $t->timestamps();
        });
        Schema::create('tour_hotspots', function (Blueprint $t) {
            $t->id();
            $t->foreignId('scene_id')->constrained('tour_scenes')->cascadeOnDelete();
            $t->foreignId('target_scene_id')->nullable()->constrained('tour_scenes')->nullOnDelete();
            $t->float('yaw');
            $t->float('pitch');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_hotspots');
        Schema::dropIfExists('tour_scenes');
        Schema::table('visual_tours', fn (Blueprint $t) => $t->dropColumn(['status', 'scene_awal_id']));
    }
};
