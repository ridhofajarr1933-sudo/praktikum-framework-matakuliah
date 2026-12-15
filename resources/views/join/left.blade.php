@extends('layouts.app')

@section('judul', 'Hasil Left Join')

@section('isi')
<h3>Data Anggota - Left join</h3>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>tanggal Pinjam</th>
</tr>
</thead>
<tbody>
        @foreach ($data as $no => $row)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->tanggal_pinjam ?? 'Belum meminjam' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection