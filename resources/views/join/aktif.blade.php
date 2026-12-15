@extends('layouts.app')
@section('judul', 'Anggota Aktif')
@section('isi')
<h3>Daftar Anggota yang Pernah Meminjam Buku</h3>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $no => $row)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $row->nama }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection