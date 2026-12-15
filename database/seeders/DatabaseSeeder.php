<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Mengisi data anggota
        Anggota::create(['nama' => 'Ani']);
        Anggota::create(['nama' => 'Budi']);
        Anggota::create(['nama' => 'Citra']);

        // Mengisi data buku
        Buku::create(['judul' => 'Pemrograman Web']);
        Buku::create(['judul' => 'Basis Data']);

        // Mengisi data peminjaman
        Peminjaman::create([
            'anggota_id' => 1,
            'buku_id' => 1,
            'tanggal_pinjam' => '2026-12-01'
        ]);

        Peminjaman::create([
            'anggota_id' => 1,
            'buku_id' => 2,
            'tanggal_pinjam' => '2026-12-02'
        ]);

        Peminjaman::create([
            'anggota_id' => 2,
            'buku_id' => 2,
            'tanggal_pinjam' => '2026-12-03'
        ]);
    }
}

