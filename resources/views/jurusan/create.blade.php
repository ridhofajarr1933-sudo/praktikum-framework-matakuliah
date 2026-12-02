<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>
</head>
<body>

    <h2>Tambah Data Jurusan</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('jurusan.store') }}" method="POST">
        @csrf

        <label>Kode Jurusan</label><br>
        <input type="text" name="kode" value="{{ old('kode') }}">
        <br><br>

        <label>Nama Jurusan</label><br>
        <input type="text" name="nama" value="{{ old('nama') }}">
        <br><br>

        <label>Jenjang</label><br>
        <select name="jenjang">
            <option value="">-- Pilih Jenjang --</option>
            <option value="S1">S1</option>
            <option value="S2">S2</option>
            <option value="S3">S3</option>
        </select>
        <br><br>

        <label>Akreditasi</label><br>
        <select name="akreditasi">
            <option value="">-- Pilih Akreditasi --</option>
            <option value="Unggul">Unggul</option>
            <option value="Akreditasi">Akreditasi</option>
            <option value="Belum terakreditasi">Belum Terakreditasi</option>
        </select>
        <br><br>

        <label>Keterangan</label><br>
        <textarea name="keterangan" rows="4" cols="40">{{ old('keterangan') }}</textarea>
        <br><br>

        <button type="submit">Simpan Data</button>

        <a href="{{ route('jurusan.index') }}">Kembali</a>

    </form>

</body>
</html>