@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

<h2 class="page-title">Data Mahasiswa</h2>

<div class="card p-3 mt-3">

    <div class="d-flex justify-content-between mb-3">
        <h5>Daftar Mahasiswa</h5>

        <a href="/mahasiswa/tambah"
           class="btn btn-primary">
           + Tambah Mahasiswa
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                    <th>Angkatan</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>2401001</td>
                    <td>Andi Saputra</td>
                    <td>PTIK</td>
                    <td>2024</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>2401002</td>
                    <td>Siti Rahma</td>
                    <td>PTIK</td>
                    <td>2024</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>2401003</td>
                    <td>Budi Pratama</td>
                    <td>PTIK</td>
                    <td>2024</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

@endsection