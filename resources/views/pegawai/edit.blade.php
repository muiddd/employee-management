<x-app-layout>
    <x-slot name="title">Edit Pegawai</x-slot>
    <x-slot name="header">Edit Data Pegawai</x-slot>

    <div class="max-w-4xl">
        <div class="mb-5">
            <a href="{{ route('pegawai.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-blue-600 transition">
                &larr; Kembali ke Daftar Pegawai
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/70">
                <h2 class="text-base font-semibold text-slate-800">Edit: {{ $pegawai->nama_lengkap }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">NIP: {{ $pegawai->nip }}</p>
            </div>

            <form method="POST" action="{{ route('pegawai.update', $pegawai) }}" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                @include('pegawai._form', ['pegawai' => $pegawai])

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('pegawai.index') }}"
                       class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>