<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h1>Form Tambah Mahasiswa</h1>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf

        <label>NIM</label><br>
        <input type="text" name="nim" value="{{ old('nim') }}"><br><br>

        <label>Nama Mahasiswa</label><br>
        <input type="text" name="nama" value="{{ old('nama') }}"><br><br>

        <label>Jenis Kelamin</label><br>
        <select name="jenis_kelamin">
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select><br><br>

        <label>Email</label><br>
        <input type="email" name="email" value="{{ old('email') }}"><br><br>

        <label>Alamat</label><br>
        <textarea name="alamat">{{ old('alamat') }}</textarea><br><br>

        <label>Program Studi</label><br>
        <select name="program_studi_id">
            <option value="">Pilih Program Studi</option>
            @foreach ($programStudi as $prodi)
                <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
            @endforeach
        </select><br><br>

        <button type="submit">Simpan Data</button>
    </form>

    <br>
    <a href="{{ route('mahasiswa.index') }}">Kembali</a>
</body>
</html>