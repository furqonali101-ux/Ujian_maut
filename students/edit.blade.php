@extends('layouts.app')

@section('title', 'Ubah Data Siswa')
@section('section', 'Ubah data siswa')

@section('content')
    <div class="page-heading">
        <div><a class="back-link" href="{{ route('students.show', $student) }}">← Kembali ke detail siswa</a><span class="eyebrow">PERBARUI DATA</span><h1>Ubah data siswa</h1><p>Perbarui informasi {{ $student->nama_lengkap }}.</p></div>
    </div>

    @include('students.form', ['formTitle' => 'Informasi siswa', 'formDescription' => 'Periksa kembali perubahan sebelum menyimpan.', 'submitLabel' => 'Simpan perubahan'])
@endsection
