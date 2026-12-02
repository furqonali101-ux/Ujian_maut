@extends('layouts.app')

@section('title', 'Tambah Siswa')
@section('section', 'Tambah siswa')

@section('content')
    <div class="page-heading">
        <div><a class="back-link" href="{{ route('students.index') }}">← Kembali ke data siswa</a><span class="eyebrow">FORMULIR SISWA</span><h1>Tambah siswa</h1><p>Lengkapi informasi berikut untuk mencatat siswa baru.</p></div>
    </div>

    @include('students.form', ['formTitle' => 'Informasi siswa', 'formDescription' => 'Pastikan data yang dimasukkan sudah sesuai.', 'submitLabel' => 'Simpan data siswa'])
@endsection
