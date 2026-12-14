<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Admin Perpustakaan',
                'email' => 'admin@example.com',
                'role' => 'admin',
            ]);
        }

        Buku::firstOrCreate(
            ['isbn' => '978-602-424-694-5'],
            [
                'judul' => 'Laut Bercerita',
                'penulis' => 'Leila S. Chudori',
                'kategori' => 'Fiksi Sejarah',
                'tahun' => 2017,
                'penerbit' => 'Kepustakaan Populer Gramedia',
                'halaman' => 394,
                'deskripsi' => 'Novel yang mengangkat kisah aktivis mahasiswa pada era 1990-an di Indonesia.',
            ]
        );

        Buku::firstOrCreate(
            ['isbn' => '978-979-97312-1-2'],
            [
                'judul' => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'kategori' => 'Fiksi Sejarah',
                'tahun' => 1980,
                'penerbit' => 'Hasta Mitra',
                'halaman' => 535,
                'deskripsi' => 'Novel pertama Tetralogi Buru tentang Minke di masa kolonial Hindia Belanda.',
            ]
        );
    }
}