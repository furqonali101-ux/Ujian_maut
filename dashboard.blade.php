@extends('layouts.app')

@section('title', 'Beranda')
@section('section', 'Beranda')

@section('content')
    <section class="welcome-banner">
        <div class="welcome-copy">
            <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> RINGKASAN SEKOLAH</span>
            <h1>Selamat datang di<br><span>SiswaKita.</span></h1>
            <p>Semua informasi siswa tersusun dalam satu tempat. Kelola data kelas dengan lebih praktis.</p>
            <a class="button button-white" href="{{ route('students.index') }}">
                Lihat data siswa
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </a>
        </div>
        <div class="welcome-visual" aria-hidden="true">
            <div class="visual-orbit orbit-one"></div>
            <div class="visual-orbit orbit-two"></div>
            <div class="visual-card visual-card-back"><span class="mini-line"></span><span class="mini-line short"></span><span class="mini-avatar"></span></div>
            <div class="visual-card visual-card-front">
                <div class="visual-card-top"><span class="visual-badge">✦</span><span class="visual-dots">•••</span></div>
                <div class="visual-people"><span class="people-avatar people-a">A</span><span class="people-avatar people-b">N</span><span class="people-avatar people-c">D</span></div>
                <div class="visual-card-caption">Data siswa<br><strong>terorganisir</strong></div>
                <div class="visual-card-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
            </div>
            <span class="visual-spark spark-one">✦</span><span class="visual-spark spark-two">✳</span>
        </div>
        <div class="banner-decoration"></div>
    </section>

    <section class="stats-grid" aria-label="Ringkasan data siswa">
        <article class="stat-card">
            <div class="stat-top"><span class="stat-icon icon-blue">◎</span><span class="stat-trend">DATA</span></div>
            <p class="stat-label">Total siswa</p>
            <div class="stat-value">{{ number_format($studentCount, 0, ',', '.') }} <span>siswa</span></div>
            <p class="stat-foot">Tercatat dalam database</p>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span class="stat-icon icon-purple">♂</span><span class="stat-trend">LAKI-LAKI</span></div>
            <p class="stat-label">Siswa laki-laki</p>
            <div class="stat-value">{{ number_format($maleCount, 0, ',', '.') }} <span>siswa</span></div>
            <p class="stat-foot">Data berdasarkan jenis kelamin</p>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span class="stat-icon icon-orange">♀</span><span class="stat-trend">PEREMPUAN</span></div>
            <p class="stat-label">Siswa perempuan</p>
            <div class="stat-value">{{ number_format($femaleCount, 0, ',', '.') }} <span>siswa</span></div>
            <p class="stat-foot">Data berdasarkan jenis kelamin</p>
        </article>
        <a class="stat-card stat-card-action" href="{{ route('students.create') }}">
            <div class="stat-top"><span class="stat-icon icon-green">＋</span><span class="stat-trend">AKSI CEPAT</span></div>
            <p class="stat-label">Tambah siswa</p>
            <div class="quick-action">Input data baru <span>→</span></div>
            <p class="stat-foot">Isi informasi siswa dengan lengkap</p>
        </a>
    </section>

    <section class="panel recent-panel">
        <div class="panel-heading">
            <div><span class="eyebrow">DIREKAM TERBARU</span><h2>Siswa terbaru</h2><p>Data siswa yang baru ditambahkan ke dalam sistem.</p></div>
            <a class="button button-outline" href="{{ route('students.index') }}">Lihat semua <span aria-hidden="true">→</span></a>
        </div>

        @if ($latestStudents->isEmpty())
            <div class="empty-state empty-dashboard">
                <span class="empty-icon">＋</span>
                <h3>Belum ada data siswa</h3>
                <p>Mulai dengan menambahkan informasi siswa pertama.</p>
                <a class="button button-primary" href="{{ route('students.create') }}">Tambah siswa</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Nama siswa</th><th>Nomor induk</th><th>Jenis kelamin</th><th>Email</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($latestStudents as $student)
                            <tr>
                                <td><div class="student-cell"><span class="avatar avatar-table">{{ strtoupper(substr($student->nama_lengkap, 0, 1)) }}</span><div><a class="student-name" href="{{ route('students.show', $student) }}">{{ $student->nama_lengkap }}</a><span class="student-meta">{{ $student->tempat_lahir }}, {{ $student->tanggal_lahir->format('d M Y') }}</span></div></div></td>
                                <td><span class="student-id">{{ $student->nomor_induk }}</span></td>
                                <td><span class="gender-badge {{ $student->jenis_kelamin === 'Perempuan' ? 'gender-female' : 'gender-male' }}">{{ $student->jenis_kelamin }}</span></td>
                                <td class="muted-cell">{{ $student->email }}</td>
                                <td class="text-right"><a class="table-action" href="{{ route('students.show', $student) }}">Detail <span aria-hidden="true">↗</span></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
