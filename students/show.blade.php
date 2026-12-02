@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('section', 'Detail siswa')

@section('content')
    <div class="page-heading detail-page-heading">
        <div><a class="back-link" href="{{ route('students.index') }}">← Kembali ke data siswa</a><span class="eyebrow">PROFIL SISWA</span><h1>Informasi siswa</h1><p>Detail data siswa yang tersimpan di dalam sistem.</p></div>
        <a class="button button-primary" href="{{ route('students.edit', $student) }}"><span aria-hidden="true">✎</span> Ubah data</a>
    </div>

    <section class="panel profile-card">
        <div class="profile-banner"></div>
        <div class="profile-main">
            <span class="avatar avatar-profile">{{ strtoupper(substr($student->nama_lengkap, 0, 1)) }}</span>
            <div class="profile-title"><span class="gender-badge {{ $student->jenis_kelamin === 'Perempuan' ? 'gender-female' : 'gender-male' }}">{{ $student->jenis_kelamin }}</span><h2>{{ $student->nama_lengkap }}</h2><p>Nomor induk <strong>{{ $student->nomor_induk }}</strong></p></div>
            <form class="delete-form" method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Hapus data {{ $student->nama_lengkap }}? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button class="button button-danger-outline" type="submit">Hapus siswa</button>
            </form>
        </div>
        <div class="profile-details">
            <div class="detail-heading"><h3>Informasi pribadi</h3><span>Data siswa</span></div>
            <dl class="detail-grid">
                <div class="detail-item"><dt>Nama lengkap</dt><dd>{{ $student->nama_lengkap }}</dd></div>
                <div class="detail-item"><dt>Nomor induk</dt><dd>{{ $student->nomor_induk }}</dd></div>
                <div class="detail-item"><dt>Jenis kelamin</dt><dd>{{ $student->jenis_kelamin }}</dd></div>
                <div class="detail-item"><dt>Tempat, tanggal lahir</dt><dd>{{ $student->tempat_lahir }}, {{ $student->tanggal_lahir->format('d F Y') }}</dd></div>
                <div class="detail-item"><dt>Nomor telepon</dt><dd><a href="tel:{{ $student->nomor_telepon }}">{{ $student->nomor_telepon }}</a></dd></div>
                <div class="detail-item"><dt>Email</dt><dd><a href="mailto:{{ $student->email }}">{{ $student->email }}</a></dd></div>
                <div class="detail-item detail-full"><dt>Alamat</dt><dd>{{ $student->alamat }}</dd></div>
            </dl>
        </div>
        <div class="profile-footnote">Data dibuat {{ $student->created_at->format('d M Y, H:i') }} · Terakhir diperbarui {{ $student->updated_at->format('d M Y, H:i') }}</div>
    </section>
@endsection
