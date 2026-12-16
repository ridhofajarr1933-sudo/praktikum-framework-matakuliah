<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    // 1. Inner Join
    public function inner()
    {
        $data = Peminjaman::join(
            'anggota',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->join(
            'buku',
            'buku.id',
            '=',
            'peminjaman.buku_id'
        )
        ->select(
            'anggota.nama',
            'buku.judul',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    // 2. Left Join
    public function left()
    {
        $data = Anggota::leftJoin(
            'peminjaman',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->select(
            'anggota.nama',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    // 3. Right Join
    public function right()
    {
        $data = Peminjaman::rightJoin(
            'anggota',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->leftJoin(
            'buku',
            'buku.id',
            '=',
            'peminjaman.buku_id'
        )
        ->select(
            'anggota.nama',
            'buku.judul',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    // 4. Relasi Eloquent
    public function relasi()
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return response()->json($data);
    }

    // 5. Anggota Aktif (memiliki peminjaman)
    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return response()->json($data);
    }

    // 6. Jumlah Peminjaman
    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return response()->json($data);
    }
}
