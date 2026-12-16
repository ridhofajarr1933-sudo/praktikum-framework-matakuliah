<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jurusan</title>
</head>
<body>

    <h2>Ubah Data Jurusan</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kode Jurusan</label><br>
        <input type="text" name="kode"
            value="{{ old('kode', $jurusan->kode) }}">
        <br><br>

        <label>Nama Jurusan</label><br>
        <input type="text" name="nama"
            value="{{ old('nama', $jurusan->nama) }}">
        <br><br>

        <label>Jenjang</label><br>
        <select name="jenjang">
            <option value="">-- Pilih Jenjang --</option>
            <option value="S1" {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>S1</option>
            <option value="S2" {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>S2</option>
            <option value="S3" {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>S3</option>
        </select>
        <br><br>

        <label>Akreditasi</label><br>
        <select name="akreditasi">
            <option value="">-- Pilih Akreditasi --</option>
            <option value="Unggul" {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>Unggul</option>
            <option value="Akreditasi" {{ old('akreditasi', $jurusan->akreditasi) == 'Akreditasi' ? 'selected' : '' }}>Akreditasi</option>
             <option value="Belum Terakreditasi" {{ old('akreditasi', $jurusan->akreditasi) == 'Belum Terakreditasi' ? 'selected' : '' }}>Belum Terakreditasi</option>
        </select>
        <br><br>

        <label>Keterangan</label><br>
        <textarea name="keterangan" rows="4" cols="40">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
        <br><br>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('jurusan.index') }}">Kembali</a>

    </form>

</body>
</html>