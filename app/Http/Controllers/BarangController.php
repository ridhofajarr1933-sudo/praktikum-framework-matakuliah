<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    // Menampilkan seluruh data barang
    public function index()
    {
        $barangs = Barang::latest()->get();

        return view('barang.index', compact('barangs'));
    }

    // Menampilkan form tambah barang
    public function create()
    {
        return view('barang.create');
    }

    // Menyimpan data barang ke database
    public function store(Request $request)
    {
        // Validasi data barang
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang',
            'nama_barang' => 'required',
            'kategori_barang' => 'required',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ], [
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah digunakan.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori_barang.required' => 'Kategori barang wajib dipilih.',
            'status.required' => 'Status barang wajib dipilih.',
            'status.in' => 'Status barang tidak valid.',
        ]);

        // Menyimpan data barang
        Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori_barang' => $request->kategori_barang,
            'status' => $request->status,
        ]);

        // Kembali ke halaman data barang dengan notifikasi
        return redirect()->route('barang.index')
            ->with('success', 'Data berhasil ditambahkan');
    }
}
