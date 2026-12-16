<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>
</head>
<body>

    <h1>Daftar Data Mata Kuliah</h1>

    @if (session('success'))
        <p style="color: green">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('matakuliah.create') }}">
        Tambah Mata Kuliah
    </a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Kode Mata Kuliah</th>
                <th>Nama Mata Kuliah</th>
                <th>Jumlah SKS</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($mataKuliahs as $index => $mataKuliah)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $mataKuliah->kode_matakuliah }}</td>
                    <td>{{ $mataKuliah->nama_matakuliah }}</td>
                    <td>{{ $mataKuliah->sks }}</td>
                    <td>
                        <a href="{{ route('matakuliah.show', $mataKuliah->id) }}">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        Belum ada data mata kuliah.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>