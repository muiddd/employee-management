<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <!-- NIP -->
    <div>
        <label for="nip" class="block text-sm font-medium text-slate-700 mb-1.5">NIP <span class="text-rose-500">*</span></label>
        <input type="text" id="nip" name="nip" value="{{ old('nip', $pegawai->nip ?? '') }}" required
               placeholder="Contoh: EMP-2026-025"
               class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
        @error('nip')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Nama Lengkap -->
    <div>
        <label for="nama_lengkap" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $pegawai->nama_lengkap ?? '') }}" required
               placeholder="Masukkan nama lengkap"
               class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
        @error('nama_lengkap')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Email -->
    <div>
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email <span class="text-rose-500">*</span></label>
        <input type="email" id="email" name="email" value="{{ old('email', $pegawai->email ?? '') }}" required
               placeholder="nama@company.com"
               class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
        @error('email')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- No Telepon -->
    <div>
        <label for="no_telepon" class="block text-sm font-medium text-slate-700 mb-1.5">No. Telepon <span class="text-rose-500">*</span></label>
        <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $pegawai->no_telepon ?? '') }}" required
               placeholder="0812xxxxxxxx"
               class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
        @error('no_telepon')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Jenis Kelamin -->
    <div>
        <label for="jenis_kelamin" class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Kelamin <span class="text-rose-500">*</span></label>
        <select id="jenis_kelamin" name="jenis_kelamin" required
                class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">-- Pilih Jenis Kelamin --</option>
            @foreach ($jenisKelaminList as $jk)
                <option value="{{ $jk }}" @selected(old('jenis_kelamin', $pegawai->jenis_kelamin ?? '') === $jk)>{{ $jk }}</option>
            @endforeach
        </select>
        @error('jenis_kelamin')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Departemen -->
    <div>
        <label for="departemen" class="block text-sm font-medium text-slate-700 mb-1.5">Departemen <span class="text-rose-500">*</span></label>
        <select id="departemen" name="departemen" required
                class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">-- Pilih Departemen --</option>
            @foreach ($departemenList as $dept)
                <option value="{{ $dept }}" @selected(old('departemen', $pegawai->departemen ?? '') === $dept)>{{ $dept }}</option>
            @endforeach
        </select>
        @error('departemen')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Jabatan -->
    <div>
        <label for="jabatan" class="block text-sm font-medium text-slate-700 mb-1.5">Jabatan <span class="text-rose-500">*</span></label>
        <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan ?? '') }}" required
               placeholder="Contoh: Staff Engineering"
               class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
        @error('jabatan')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Status Kepegawaian -->
    <div>
        <label for="status_pegawai" class="block text-sm font-medium text-slate-700 mb-1.5">Status Kepegawaian <span class="text-rose-500">*</span></label>
        <select id="status_pegawai" name="status_pegawai" required
                class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">-- Pilih Status --</option>
            @foreach ($statusPegawaiList as $status)
                <option value="{{ $status }}" @selected(old('status_pegawai', $pegawai->status_pegawai ?? 'Kontrak') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status_pegawai')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Tanggal Masuk -->
    <div>
        <label for="tanggal_masuk" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Masuk <span class="text-rose-500">*</span></label>
        <input type="date" id="tanggal_masuk" name="tanggal_masuk"
               value="{{ old('tanggal_masuk', isset($pegawai) && $pegawai->tanggal_masuk ? $pegawai->tanggal_masuk->format('Y-m-d') : '') }}" required
               class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
        @error('tanggal_masuk')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Status Aktif -->
    <div>
        <label for="status_aktif" class="block text-sm font-medium text-slate-700 mb-1.5">Status Aktif <span class="text-rose-500">*</span></label>
        <select id="status_aktif" name="status_aktif" required
                class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            @foreach ($statusAktifList as $aktif)
                <option value="{{ $aktif }}" @selected(old('status_aktif', $pegawai->status_aktif ?? 'Aktif') === $aktif)>{{ $aktif }}</option>
            @endforeach
        </select>
        @error('status_aktif')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>