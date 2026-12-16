<x-app-layout>
    <x-slot name="title">Data Pegawai</x-slot>
    <x-slot name="header">Manajemen Data Pegawai</x-slot>

    <div x-data="{ deleteModal: false, deleteUrl: '', deleteName: '' }" class="space-y-6">
        <!-- Header & Tombol Tambah -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-800">Daftar Pegawai</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Menampilkan {{ $pegawais->count() }} dari total {{ $pegawais->total() }} pegawai.
                </p>
            </div>

            <a href="{{ route('pegawai.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Pegawai
            </a>
        </div>

        <!-- Bar Pencarian & Filter -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <form method="GET" action="{{ route('pegawai.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                <div class="lg:col-span-4">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari NIP, nama, email, atau jabatan..."
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div class="lg:col-span-2">
                    <select name="departemen" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Departemen</option>
                        @foreach ($departemenList as $dept)
                            <option value="{{ $dept }}" @selected(request('departemen') === $dept)>{{ $dept }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <select name="status_pegawai" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Status</option>
                        @foreach ($statusPegawaiList as $status)
                            <option value="{{ $status }}" @selected(request('status_pegawai') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <select name="status_aktif" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Keaktifan</option>
                        @foreach ($statusAktifList as $aktif)
                            <option value="{{ $aktif }}" @selected(request('status_aktif') === $aktif)>{{ $aktif }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium transition">
                        Filter
                    </button>
                    @if (request()->hasAny(['search', 'departemen', 'status_pegawai', 'status_aktif']))
                        <a href="{{ route('pegawai.index') }}"
                           class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 text-sm font-medium transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Pegawai -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 text-left font-semibold">Pegawai</th>
                            <th class="px-5 py-3.5 text-left font-semibold">Departemen & Jabatan</th>
                            <th class="px-5 py-3.5 text-left font-semibold">Kontak</th>
                            <th class="px-5 py-3.5 text-left font-semibold">Status</th>
                            <th class="px-5 py-3.5 text-left font-semibold">Tanggal Masuk</th>
                            <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($pegawais as $pegawai)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-slate-800">{{ $pegawai->nama_lengkap }}</div>
                                    <div class="text-xs text-slate-500 font-mono mt-0.5">{{ $pegawai->nip }}</div>
                                    <div class="text-xs text-slate-400">{{ $pegawai->email }}</div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="font-medium text-slate-700">{{ $pegawai->departemen }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $pegawai->jabatan }}</div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="text-slate-700">{{ $pegawai->no_telepon }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5">{{ $pegawai->jenis_kelamin }}</div>
                                </td>
                                <td class="px-5 py-3 space-y-1">
                                    @php
                                        $badgeStatus = match ($pegawai->status_pegawai) {
                                            'Tetap' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'Kontrak' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            default => 'bg-purple-50 text-purple-700 border-purple-200',
                                        };
                                        $badgeAktif = $pegawai->status_aktif === 'Aktif'
                                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                            : 'bg-rose-50 text-rose-700 border-rose-200';
                                    @endphp
                                    <div class="flex flex-wrap gap-1.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $badgeStatus }}">
                                            {{ $pegawai->status_pegawai }}
                                        </span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $badgeAktif }}">
                                            {{ $pegawai->status_aktif }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-slate-600 whitespace-nowrap">
                                    {{ $pegawai->tanggal_masuk->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('pegawai.edit', $pegawai) }}"
                                           class="px-3 py-1.5 rounded-lg text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 transition">
                                            Edit
                                        </a>
                                        <button type="button"
                                                data-url="{{ route('pegawai.destroy', $pegawai) }}"
                                                data-name="{{ $pegawai->nama_lengkap }}"
                                                @click="deleteUrl = $el.dataset.url; deleteName = $el.dataset.name; deleteModal = true"
                                                class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                    <p class="font-medium text-slate-700">Data pegawai tidak ditemukan.</p>
                                    <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci pencarian/filter atau tambahkan pegawai baru.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pegawais->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $pegawais->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Konfirmasi Hapus -->
        <div x-show="deleteModal"
             x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 px-4"
             style="display: none;">
            <div @click.away="deleteModal = false"
                 class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 p-6">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 font-bold">
                        !
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Hapus Data Pegawai?</h3>
                        <p class="text-sm text-slate-600 mt-1">
                            Anda yakin ingin menghapus data pegawai <strong class="text-slate-900" x-text="deleteName"></strong>? Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <button type="button" @click="deleteModal = false"
                            class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <form method="POST" :action="deleteUrl">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition">
                            Ya, Hapus Data
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>