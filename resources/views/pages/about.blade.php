@extends('layouts.master')

@section('content')
<h1>Tentang Kami</h1>
<hr>
<div class="card">
    <div class="card-header">Data Mahasiswa</div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Nama:</strong> {{ $nama }}</li>
            <li class="list-group-item"><strong>Kelas:</strong> {{ $kelas }}</li>
            <li class="list-group-item"><strong>NIM:</strong> {{ $nim }}</li>
        </ul>
    </div>
</div>
@endsection
