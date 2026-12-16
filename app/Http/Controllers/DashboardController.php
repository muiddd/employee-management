<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPegawai = Pegawai::count();
        $pegawaiAktif = Pegawai::where('status_aktif', 'Aktif')->count();
        $pegawaiNonaktif = $totalPegawai - $pegawaiAktif;
        $pegawaiTetap = Pegawai::where('status_pegawai', 'Tetap')->count();
        $pegawaiKontrak = Pegawai::where('status_pegawai', 'Kontrak')->count();
        $pegawaiMagang = Pegawai::where('status_pegawai', 'Magang')->count();
        $persenAktif = $totalPegawai > 0 ? round(($pegawaiAktif / $totalPegawai) * 100) : 0;

        $deptCounts = Pegawai::selectRaw('departemen, COUNT(*) as total')
            ->groupBy('departemen')
            ->pluck('total', 'departemen');

        $departemenLabels = Pegawai::DEPARTEMEN_LIST;
        $departemenData = array_map(
            fn (string $dept) => (int) ($deptCounts[$dept] ?? 0),
            $departemenLabels
        );

        $statusCounts = Pegawai::selectRaw('status_pegawai, COUNT(*) as total')
            ->groupBy('status_pegawai')
            ->pluck('total', 'status_pegawai');

        $statusLabels = Pegawai::STATUS_PEGAWAI_LIST;
        $statusData = array_map(
            fn (string $status) => (int) ($statusCounts[$status] ?? 0),
            $statusLabels
        );

        $pegawaiTerbaru = Pegawai::latest()->take(5)->get();

        return view('dashboard', [
            'totalPegawai' => $totalPegawai,
            'pegawaiAktif' => $pegawaiAktif,
            'pegawaiNonaktif' => $pegawaiNonaktif,
            'pegawaiTetap' => $pegawaiTetap,
            'pegawaiKontrak' => $pegawaiKontrak,
            'pegawaiMagang' => $pegawaiMagang,
            'persenAktif' => $persenAktif,
            'jumlahDepartemen' => count(Pegawai::DEPARTEMEN_LIST),
            'departemenLabels' => $departemenLabels,
            'departemenData' => $departemenData,
            'statusLabels' => $statusLabels,
            'statusData' => $statusData,
            'pegawaiTerbaru' => $pegawaiTerbaru,
        ]);
    }
}