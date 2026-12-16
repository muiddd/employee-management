<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pegawai::query();

        // Pencarian berdasarkan NIP, nama, email, atau jabatan
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        // Filter Departemen
        if ($request->filled('departemen')) {
            $query->where('departemen', $request->departemen);
        }

        // Filter Status Kepegawaian
        if ($request->filled('status_pegawai')) {
            $query->where('status_pegawai', $request->status_pegawai);
        }

        // Filter Status Aktif
        if ($request->filled('status_aktif')) {
            $query->where('status_aktif', $request->status_aktif);
        }

        // Urutkan terbaru & pagination 6 data per halaman (query filter tetap terjaga saat pindah halaman)
        $pegawais = $query->latest()->paginate(6)->withQueryString();

        return view('pegawai.index', [
            'pegawais' => $pegawais,
            'departemenList' => Pegawai::DEPARTEMEN_LIST,
            'statusPegawaiList' => Pegawai::STATUS_PEGAWAI_LIST,
            'statusAktifList' => Pegawai::STATUS_AKTIF_LIST,
        ]);
    }

    public function create(): View
    {
        return view('pegawai.create', [
            'departemenList' => Pegawai::DEPARTEMEN_LIST,
            'statusPegawaiList' => Pegawai::STATUS_PEGAWAI_LIST,
            'statusAktifList' => Pegawai::STATUS_AKTIF_LIST,
            'jenisKelaminList' => Pegawai::JENIS_KELAMIN_LIST,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePegawai($request);

        Pegawai::create($validated);

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function edit(Pegawai $pegawai): View
    {
        return view('pegawai.edit', [
            'pegawai' => $pegawai,
            'departemenList' => Pegawai::DEPARTEMEN_LIST,
            'statusPegawaiList' => Pegawai::STATUS_PEGAWAI_LIST,
            'statusAktifList' => Pegawai::STATUS_AKTIF_LIST,
            'jenisKelaminList' => Pegawai::JENIS_KELAMIN_LIST,
        ]);
    }

    public function update(Request $request, Pegawai $pegawai): RedirectResponse
    {
        $validated = $this->validatePegawai($request, $pegawai);

        $pegawai->update($validated);

        return redirect()
            ->route('pegawai.index')
            ->with('success', "Data pegawai {$pegawai->nama_lengkap} berhasil diperbarui.");
    }

    public function destroy(Pegawai $pegawai): RedirectResponse
    {
        $nama = $pegawai->nama_lengkap;
        $pegawai->delete();

        return redirect()
            ->route('pegawai.index')
            ->with('success', "Data pegawai {$nama} berhasil dihapus.");
    }

    private function validatePegawai(Request $request, ?Pegawai $pegawai = null): array
    {
        return $request->validate([
            'nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('pegawais', 'nip')->ignore($pegawai?->id),
            ],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:120',
                Rule::unique('pegawais', 'email')->ignore($pegawai?->id),
            ],
            'no_telepon' => ['required', 'string', 'max:20'],
            'jenis_kelamin' => ['required', Rule::in(Pegawai::JENIS_KELAMIN_LIST)],
            'departemen' => ['required', Rule::in(Pegawai::DEPARTEMEN_LIST)],
            'jabatan' => ['required', 'string', 'max:80'],
            'status_pegawai' => ['required', Rule::in(Pegawai::STATUS_PEGAWAI_LIST)],
            'tanggal_masuk' => ['required', 'date'],
            'status_aktif' => ['required', Rule::in(Pegawai::STATUS_AKTIF_LIST)],
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar pada pegawai lain.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar pada pegawai lain.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'departemen.required' => 'Departemen wajib dipilih.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'status_pegawai.required' => 'Status kepegawaian wajib dipilih.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'status_aktif.required' => 'Status aktif wajib dipilih.',
        ]);
    }
}