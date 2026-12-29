<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = ['Sejarah', 'Adat Istiadat', 'Bahasa', 'Pakaian Adat', 'Kesenian', 'Kuliner Lokal', 'Wisata Cagar Budaya'];

        foreach ($kategori as $i => $nama) {
            Kategori::updateOrCreate(['slug' => Str::slug($nama)], ['nama' => $nama, 'urutan' => $i + 1]);
        }

        User::unguarded(fn () => User::updateOrCreate(
            ['email' => 'admin@ensiklopedia.test'],
            ['name' => 'SuperAdmin', 'username' => 'SuperAdmin', 'password' => Hash::make('admin241001#9')]
        ));
    }
}
