<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
</head>
<body>

<h2>Tambah Data Siswa</h2>

<form action="{{ route('siswa.store') }}" method="POST">

    @csrf

    <label>Nama</label><br>
    <input type="text" name="nama"><br><br>

    <label>Kelas</label><br>
    <input type="text" name="kelas"><br><br>

    <button type="submit">Simpan</button>

</form>

<br>

<a href="{{ route('siswa.index') }}">Kembali</a>

</body>
</html>