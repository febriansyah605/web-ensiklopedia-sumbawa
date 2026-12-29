<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikels', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kategori_id')->nullable()->constrained('kategoris')->nullOnDelete();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('judul', 75);
            $t->string('slug', 100)->unique();
            $t->string('gambar')->nullable();
            $t->longText('isi')->nullable();
            $t->text('sumber')->nullable();
            $t->enum('status', ['draft', 'terbit'])->default('draft');
            $t->timestamp('tayang_pada')->nullable();
            $t->timestamps();
            $t->index(['status', 'tayang_pada']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikels');
    }
};
