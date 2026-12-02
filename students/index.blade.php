@extends('layouts.app')

@section('title', 'Data Siswa')
@section('section', 'Data siswa')

@section('content')
    <div class="page-heading">
        <div><span class="eyebrow">DIREKTORI SISWA</span><h1>Data siswa</h1><p>Kelola informasi siswa dalam satu direktori yang rapi.</p></div>
        <a class="button button-primary" href="{{ route('students.create') }}"><span class="button-plus">＋</span> Tambah siswa</a>
    </div>

    <section class="panel list-panel">
        <div class="list-toolbar">
            <div><h2>Semua siswa <span class="count-pill">{{ $students->total() }}</span></h2><p>Daftar informasi siswa yang tersimpan.</p></div>
            <form class="filter-form" method="GET" action="{{ route('students.index') }}">
                <label class="search-box">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama, nomor induk, email..." aria-label="Cari siswa">
                </label>
                <select name="gender" aria-label="Filter jenis kelamin">
                    <option value="">Semua jenis kelamin</option>
                    <option value="Laki-laki" @selected(request('gender') === 'Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected(request('gender') === 'Perempuan')>Perempuan</option>
                </select>
                <button class="button button-outline filter-button" type="submit">Terapkan</button>
                @if ($search || request('gender'))
                    <a class="clear-filter" href="{{ route('students.index') }}">Reset</a>
                @endif
            </form>
        </div>

        @if ($students->isEmpty())
            <div class="empty-state">
                <span class="empty-icon">⌕</span>
                <h3>{{ $search || request('gender') ? 'Data tidak ditemukan' : 'Belum ada data siswa' }}</h3>
                <p>{{ $search || request('gender') ? 'Coba ubah kata kunci atau filter pencarian.' : 'Tambahkan data siswa agar direktori mulai terisi.' }}</p>
                @if ($search || request('gender'))
                    <a class="button button-outline" href="{{ route('students.index') }}">Hapus filter</a>
                @else
                    <a class="button button-primary" href="{{ route('students.create') }}">Tambah siswa</a>
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Nama siswa</th><th>Nomor induk</th><th>Jenis kelamin</th><th>Tempat, tanggal lahir</th><th>Email</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td><div class="student-cell"><span class="avatar avatar-table">{{ strtoupper(substr($student->nama_lengkap, 0, 1)) }}</span><div><a class="student-name" href="{{ route('students.show', $student) }}">{{ $student->nama_lengkap }}</a><span class="student-meta">{{ $student->nomor_telepon }}</span></div></div></td>
                                <td><span class="student-id">{{ $student->nomor_induk }}</span></td>
                                <td><span class="gender-badge {{ $student->jenis_kelamin === 'Perempuan' ? 'gender-female' : 'gender-male' }}">{{ $student->jenis_kelamin }}</span></td>
                                <td><span class="table-primary-text">{{ $student->tempat_lahir }}</span><span class="student-meta">{{ $student->tanggal_lahir->format('d M Y') }}</span></td>
                                <td class="muted-cell">{{ $student->email }}</td>
                                <td class="text-right"><a class="table-action" href="{{ route('students.show', $student) }}">Lihat <span aria-hidden="true">↗</span></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($students->hasPages())
                <div class="pagination-wrap">{{ $students->links() }}</div>
            @endif
        @endif
    </section>
@endsection
