@extends('layouts.app')

@section('judul', 'Hasil Eloquent Relationship')

@section('isi')

<h3>Data Peminjaman Buku - Eloquent Relationship</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($data as $no => $row)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $row->anggota->nama }}</td>
            <td>{{ $row->buku->judul }}</td>
            <td>{{ $row->tanggal_pinjam }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection