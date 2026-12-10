@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h2>{{ $jumlahMahasiswa }}</h2>
<h2>{{ $jumlahProgramStudi }}</h2>
<p>Selamat Datang di Sistem Informasi Administrasi Mahasiswa</p>

<div class="row mt-4">

    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white p-3">
            <h5>Total Mahasiswa</h5>
            <h2>120</h2>
            <p>Data Mahasiswa</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card bg-success text-white p-3">
            <h5>Program Studi</h5>
            <h2>3</h2>
            <p>Program Studi Aktif</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card bg-warning text-dark p-3">
            <h5>Angkatan</h5>
            <h2>2024</h2>
            <p>Data Angkatan</p>
        </div>
    </div>

</div>

<div class="card mt-4 p-3">
    <h5>Informasi Sistem</h5>
    <p>Website ini digunakan untuk membantu pengelolaan
    administrasi data mahasiswa.</p>
</div>

@endsection