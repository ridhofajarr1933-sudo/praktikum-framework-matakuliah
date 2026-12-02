<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jurusan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }

        a {
            margin-right: 5px;
        }
    </style>
</head>
<body>

    <h2>Data Jurusan</h2>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('jurusan.create') }}">Tambah Jurusan</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Jurusan</th>
                <th>Jenjang</th>
                <th>Akreditasi</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($jurusans as $jurusan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jurusan->kode }}</td>
                    <td>{{ $jurusan->nama }}</td>
                    <td>{{ $jurusan->jenjang }}</td>
                    <td>{{ $jurusan->akreditasi }}</td>
                    <td>{{ $jurusan->keterangan }}</td>
                    <td>
                        <a href="{{ route('jurusan.show', $jurusan->id) }}">
                            Detail
                        </a>

                        <a href="{{ route('jurusan.edit', $jurusan->id) }}">
                            Ubah
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data jurusan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>