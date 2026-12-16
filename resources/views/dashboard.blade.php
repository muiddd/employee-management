<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    <x-slot name="header">Dashboard Analitik Pegawai</x-slot>

    <div class="space-y-6">
        <!-- Sambutan Singkat + Tombol Cepat -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-800">Ringkasan Data Pegawai</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Statistik dan grafik di bawah diperbarui otomatis berdasarkan data pegawai terkini.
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

        <!-- 4 Kartu Statistik (KPI Cards) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <!-- Total Pegawai -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pegawai</p>
                    <span class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-3">{{ $totalPegawai }}</p>
                <p class="text-xs text-slate-500 mt-1">Tersebar di {{ $jumlahDepartemen }} departemen</p>
            </div>

            <!-- Pegawai Aktif -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pegawai Aktif</p>
                    <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-3">{{ $pegawaiAktif }}</p>
                <p class="text-xs text-emerald-600 font-medium mt-1">
                    {{ $persenAktif }}% aktif <span class="text-slate-400 font-normal">&middot; {{ $pegawaiNonaktif }} nonaktif</span>
                </p>
            </div>

            <!-- Pegawai Tetap -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pegawai Tetap</p>
                    <span class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-3">{{ $pegawaiTetap }}</p>
                <p class="text-xs text-slate-500 mt-1">Karyawan berstatus tetap</p>
            </div>

            <!-- Kontrak & Magang -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kontrak & Magang</p>
                    <span class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-3">{{ $pegawaiKontrak + $pegawaiMagang }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $pegawaiKontrak }} Kontrak &middot; {{ $pegawaiMagang }} Magang</p>
            </div>
        </div>

        <!-- Baris Grafik Dinamis (Chart.js) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Bar Chart: Pegawai per Departemen -->
            <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="mb-4">
                    <h3 class="text-sm font-bold text-slate-800">Distribusi Pegawai per Departemen</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Jumlah total pegawai di masing-masing unit kerja</p>
                </div>
                <div class="relative h-72">
                    <canvas id="departemenChart"></canvas>
                </div>
            </div>

            <!-- Doughnut Chart: Status Kepegawaian -->
            <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="mb-4">
                    <h3 class="text-sm font-bold text-slate-800">Komposisi Status Kepegawaian</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbandingan pegawai Tetap, Kontrak, dan Magang</p>
                </div>
                <div class="relative h-72">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabel 5 Pegawai Terbaru -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Pegawai Terbaru Ditambahkan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">5 data pegawai terakhir yang masuk ke sistem</p>
                </div>
                <a href="{{ route('pegawai.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold">Pegawai</th>
                            <th class="px-6 py-3 text-left font-semibold">Departemen</th>
                            <th class="px-6 py-3 text-left font-semibold">Jabatan</th>
                            <th class="px-6 py-3 text-left font-semibold">Status</th>
                            <th class="px-6 py-3 text-left font-semibold">Tanggal Masuk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($pegawaiTerbaru as $pegawai)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-3.5">
                                    <div class="font-semibold text-slate-800">{{ $pegawai->nama_lengkap }}</div>
                                    <div class="text-xs text-slate-400 font-mono">{{ $pegawai->nip }}</div>
                                </td>
                                <td class="px-6 py-3.5 text-slate-700">{{ $pegawai->departemen }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $pegawai->jabatan }}</td>
                                <td class="px-6 py-3.5">
                                    @php
                                        $badgeStatus = match ($pegawai->status_pegawai) {
                                            'Tetap' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'Kontrak' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            default => 'bg-purple-50 text-purple-700 border-purple-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $badgeStatus }}">
                                        {{ $pegawai->status_pegawai }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-slate-500 whitespace-nowrap">
                                    {{ $pegawai->tanggal_masuk->translatedFormat('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-500 text-sm">
                                    Belum ada data pegawai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const departemenLabels = @json($departemenLabels);
                const departemenData = @json($departemenData);
                const statusLabels = @json($statusLabels);
                const statusData = @json($statusData);

                // 1. Bar Chart — Pegawai per Departemen
                const deptCtx = document.getElementById('departemenChart');
                if (deptCtx && window.Chart) {
                    new window.Chart(deptCtx, {
                        type: 'bar',
                        data: {
                            labels: departemenLabels,
                            datasets: [{
                                label: 'Jumlah Pegawai',
                                data: departemenData,
                                backgroundColor: '#2563eb',
                                hoverBackgroundColor: '#1d4ed8',
                                borderRadius: 8,
                                maxBarThickness: 42,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => ` ${ctx.parsed.y} Pegawai`
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        precision: 0,
                                        stepSize: 1,
                                        color: '#64748b'
                                    },
                                    grid: { color: '#f1f5f9' }
                                },
                                x: {
                                    ticks: { color: '#475569' },
                                    grid: { display: false }
                                }
                            }
                        }
                    });
                }

                // 2. Doughnut Chart — Komposisi Status Kepegawaian
                const statusCtx = document.getElementById('statusChart');
                if (statusCtx && window.Chart) {
                    new window.Chart(statusCtx, {
                        type: 'doughnut',
                        data: {
                            labels: statusLabels,
                            datasets: [{
                                data: statusData,
                                backgroundColor: ['#2563eb', '#f59e0b', '#8b5cf6'],
                                hoverOffset: 6,
                                borderWidth: 2,
                                borderColor: '#ffffff'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '64%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        padding: 18,
                                        usePointStyle: true,
                                        color: '#334155',
                                        font: { size: 12 }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => {
                                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                            const val = ctx.parsed;
                                            const pct = total > 0 ? Math.round((val / total) * 100) : 0;
                                            return ` ${ctx.label}: ${val} Pegawai (${pct}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
</x-app-layout>