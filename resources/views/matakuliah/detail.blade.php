
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Mata Kuliah</title>
</head>
<body>

    <h1>Detail Mata Kuliah</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Kode Mata Kuliah</th>
            <td>{{ $mataKuliah->kode_matakuliah }}</td>
        </tr>

        <tr>
            <th>Nama Mata Kuliah</th>
            <td>{{ $mataKuliah->nama_matakuliah }}</td>
        </tr>

        <tr>
            <th>Jumlah SKS</th>
            <td>{{ $mataKuliah->sks }}</td>
        </tr>

        <tr>
            <th>Tanggal Dibuat</th>
            <td>{{ $mataKuliah->created_at }}</td>
        </tr>

        <tr>
            <th>Tanggal Diperbarui</th>
            <td>{{ $mataKuliah->updated_at }}</td>
        </tr>
    </table>

    <br>

    <a href="{{ route('matakuliah.index') }}">Kembali</a>

</body>
</html>
