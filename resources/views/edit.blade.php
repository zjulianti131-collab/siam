@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')

<h3>Edit Data Mahasiswa</h3>

<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>NIM</label>
        <input type="text" name="nim" class="form-control"
               value="{{ $mahasiswa->nim }}" required>
    </div>

    <div class="mb-3">
        <label>Nama Mahasiswa</label>
        <input type="text" name="nama" class="form-control"
               value="{{ $mahasiswa->nama }}" required>
    </div>

    <div class="mb-3">
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control" required>
            <option value="Laki-laki"
                {{ $mahasiswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                Laki-laki
            </option>
            <option value="Perempuan"
                {{ $mahasiswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                Perempuan
            </option>
        </select>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ $mahasiswa->email }}" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required>{{ $mahasiswa->alamat }}</textarea>
    </div>

    <div class="mb-3">
        <label>Program Studi</label>
        <select name="program_studi_id" class="form-control" required>
            @foreach($programStudi as $prodi)
                <option value="{{ $prodi->id }}"
                    {{ $mahasiswa->program_studi_id == $prodi->id ? 'selected' : '' }}>
                    {{ $prodi->nama_prodi }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        Update Data
    </button>

    <a href="/mahasiswa" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection