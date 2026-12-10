@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')

<h2 class="page-title">Tambah Mahasiswa</h2>

<div class="card p-4 mt-3">

    <h5>Formulir Data Mahasiswa</h5>

    <form id="formMahasiswa">

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" class="form-control"
                   id="nim" placeholder="Masukkan NIM">
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control"
                   id="nama" placeholder="Masukkan nama">
        </div>

        <div class="mb-3">
            <label class="form-label">Program Studi</label>
            <select class="form-select" id="prodi">
                <option value="">Pilih Program Studi</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Angkatan</label>
            <input type="number" class="form-control"
                   id="angkatan" placeholder="Contoh: 2024">
        </div>

        <div class="alert alert-info">
            Pratinjau Nama: <strong id="previewNama">-</strong>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="/mahasiswa" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection