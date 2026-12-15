@extends('layouts.app')

@section('judul', 'Hasil Inner Join')

@section('isi')

<h3>Data Peminjaman Buku - Inner Join</h3>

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
            <td>{{ $row->nama }}</td>
            <td>{{ $row->judul }}</td>
            <td>{{ $row->tanggal_pinjam }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
