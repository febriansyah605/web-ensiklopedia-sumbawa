<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();
            $t->foreignId('artikel_id')->nullable()->constrained('artikels')->nullOnDelete();
            $t->timestamp('dikunjungi_pada')->useCurrent();
            $t->index(['kategori_id', 'dikunjungi_pada']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};
