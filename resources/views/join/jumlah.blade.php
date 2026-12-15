@extends('layouts.app')
@section('judul', 'Jumlah Peminjaman')
@section('isi')
<h3>Jumlah Peminjaman Buku Setiap Anggota</h3>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Jumlah Pinjam</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $no => $row)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->peminjaman_count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection