<form class="panel student-form" method="POST" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">
    @csrf
    @if ($student->exists)
        @method('PUT')
    @endif

    <div class="form-heading"><div><h2>{{ $formTitle }}</h2><p>{{ $formDescription }}</p></div><span class="required-note"><span>*</span> Wajib diisi</span></div>

    @if ($errors->any())
        <div class="alert alert-error" role="alert">
            <strong>Periksa kembali formulir.</strong>
            <span>Beberapa data belum sesuai. Perbaiki kolom yang ditandai di bawah.</span>
        </div>
    @endif

    <div class="form-grid">
        <div class="field">
            <label for="nomor_induk">Nomor induk <span>*</span></label>
            <input id="nomor_induk" name="nomor_induk" type="text" value="{{ old('nomor_induk', $student->nomor_induk) }}" placeholder="Contoh: XI-2026-001" maxlength="30" required @class(['field-error' => $errors->has('nomor_induk')])>
            @error('nomor_induk')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="field">
            <label for="nama_lengkap">Nama lengkap <span>*</span></label>
            <input id="nama_lengkap" name="nama_lengkap" type="text" value="{{ old('nama_lengkap', $student->nama_lengkap) }}" placeholder="Masukkan nama lengkap" maxlength="150" required @class(['field-error' => $errors->has('nama_lengkap')])>
            @error('nama_lengkap')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="field">
            <label for="jenis_kelamin">Jenis kelamin <span>*</span></label>
            <select id="jenis_kelamin" name="jenis_kelamin" required @class(['field-error' => $errors->has('jenis_kelamin')])>
                <option value="">Pilih jenis kelamin</option>
                <option value="Laki-laki" @selected(old('jenis_kelamin', $student->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
                <option value="Perempuan" @selected(old('jenis_kelamin', $student->jenis_kelamin) === 'Perempuan')>Perempuan</option>
            </select>
            @error('jenis_kelamin')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="field">
            <label for="tempat_lahir">Tempat lahir <span>*</span></label>
            <input id="tempat_lahir" name="tempat_lahir" type="text" value="{{ old('tempat_lahir', $student->tempat_lahir) }}" placeholder="Contoh: Bandung" maxlength="100" required @class(['field-error' => $errors->has('tempat_lahir')])>
            @error('tempat_lahir')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="field">
            <label for="tanggal_lahir">Tanggal lahir <span>*</span></label>
            <input id="tanggal_lahir" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $student->tanggal_lahir?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required @class(['field-error' => $errors->has('tanggal_lahir')])>
            @error('tanggal_lahir')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="field">
            <label for="nomor_telepon">Nomor telepon <span>*</span></label>
            <input id="nomor_telepon" name="nomor_telepon" type="tel" value="{{ old('nomor_telepon', $student->nomor_telepon) }}" placeholder="Contoh: 081234567890" maxlength="25" required @class(['field-error' => $errors->has('nomor_telepon')])>
            @error('nomor_telepon')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="field field-full">
            <label for="email">Email <span>*</span></label>
            <input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" placeholder="nama@email.com" maxlength="255" required @class(['field-error' => $errors->has('email')])>
            @error('email')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="field field-full">
            <label for="alamat">Alamat <span>*</span></label>
            <textarea id="alamat" name="alamat" rows="4" placeholder="Masukkan alamat lengkap siswa" maxlength="2000" required @class(['field-error' => $errors->has('alamat')])>{{ old('alamat', $student->alamat) }}</textarea>
            @error('alamat')<small class="error-text">{{ $message }}</small>@enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="button button-outline" href="{{ $student->exists ? route('students.show', $student) : route('students.index') }}">Batal</a>
        <button class="button button-primary" type="submit">{{ $submitLabel }} <span aria-hidden="true">→</span></button>
    </div>
</form>
