<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        input[type="text"], select {
            padding: 8px;
            width: 300px;
        }

        button {
            padding: 10px 20px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

    <h2>FORM TAMBAH DATA BARANG</h2>

    <form action="{{ route('barang.store') }}" method="POST">
        @csrf

        <label>Kode Barang</label><br>
        <input type="text" name="kode_barang"
            value="{{ old('kode_barang') }}">
        @error('kode_barang')
            <p class="error">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Nama Barang</label><br>
        <input type="text" name="nama_barang"
            value="{{ old('nama_barang') }}">
        @error('nama_barang')
            <p class="error">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Kategori Barang</label><br>
        <select name="kategori_barang">
            <option value="">-- Pilih Kategori --</option>
            <option value="Elektronik">Elektronik</option>
            <option value="Alat Tulis">Alat Tulis</option>
            <option value="Perabot">Perabot</option>
            <option value="Pakaian">Pakaian</option>
            <option value="Lainnya">Lainnya</option>
        </select>

        @error('kategori_barang')
            <p class="error">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Status Barang</label><br>

        <input type="radio" name="status" value="Aktif">
        Aktif

        <input type="radio" name="status" value="Tidak Aktif">
        Tidak Aktif

        @error('status')
            <p class="error">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Simpan Data</button>

        <a href="{{ route('barang.index') }}">Kembali</a>

    </form>

</body>
</html>