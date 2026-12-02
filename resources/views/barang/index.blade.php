<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #222;
        }

        h2 {
            font-size: 28px;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: auto;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 14px 12px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #333;
            color: white;
            white-space: nowrap;
        }

        td:nth-child(2) {
            white-space: nowrap;
        }

        td:nth-child(5) {
            min-width: 115px;
        }

        td:nth-child(6) {
            min-width: 120px;
            white-space: nowrap;
        }

        .aktif {
            display: inline-block;
            background-color: #d4edda;
            color: green;
            padding: 8px 14px;
            white-space: nowrap;
        }

        .tidak-aktif {
            display: inline-block;
            background-color: #f8d7da;
            color: red;
            padding: 8px 14px;
            white-space: nowrap;
        }

        .success {
            background-color: #d4edda;
            color: green;
            padding: 15px;
            margin-bottom: 20px;
        }

        .tambah {
            display: inline-block;
            background-color: green;
            color: white;
            padding: 15px 20px;
            text-decoration: none;
        }

        .tambah:hover {
            background-color: darkgreen;
        }
    </style>
</head>

<body>

    <h2>DATA BARANG</h2>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('barang.create') }}" class="tambah">
        + Tambah Barang
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori Barang</th>
                <th>Status</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($barangs as $barang)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $barang->kode_barang }}</td>

                    <td>{{ $barang->nama_barang }}</td>

                    <td>{{ $barang->kategori_barang }}</td>

                    <td>
                        @if ($barang->status == 'Aktif')
                            <span class="aktif">Aktif</span>
                        @else
                            <span class="tidak-aktif">Tidak Aktif</span>
                        @endif
                    </td>

                    <td>
                        {{ $barang->created_at->format('d-m-Y') }}
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6">
                        Belum ada data barang.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
