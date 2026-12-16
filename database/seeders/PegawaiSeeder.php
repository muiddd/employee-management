<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nip' => 'EMP-2021-001', 'nama_lengkap' => 'Budi Santoso', 'email' => 'budi.santoso@company.com', 'no_telepon' => '081234560001', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Supervisor Produksi', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2021-03-10', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2021-002', 'nama_lengkap' => 'Siti Aminah', 'email' => 'siti.aminah@company.com', 'no_telepon' => '081234560002', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'Quality Control', 'jabatan' => 'QC Inspector Senior', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2021-05-14', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2021-003', 'nama_lengkap' => 'Hendra Wijaya', 'email' => 'hendra.wijaya@company.com', 'no_telepon' => '081234560003', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Engineering', 'jabatan' => 'Process Engineer', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2021-08-02', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2022-004', 'nama_lengkap' => 'Dewi Lestari', 'email' => 'dewi.lestari@company.com', 'no_telepon' => '081234560004', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'HRD & GA', 'jabatan' => 'HR Generalist', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2022-01-17', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2022-005', 'nama_lengkap' => 'Agus Pratama', 'email' => 'agus.pratama@company.com', 'no_telepon' => '081234560005', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Operator CNC', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2022-02-21', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2022-006', 'nama_lengkap' => 'Rina Kartika', 'email' => 'rina.kartika@company.com', 'no_telepon' => '081234560006', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'Finance', 'jabatan' => 'Staff Accounting', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2022-04-04', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2022-007', 'nama_lengkap' => 'Dimas Saputra', 'email' => 'dimas.saputra@company.com', 'no_telepon' => '081234560007', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'IT', 'jabatan' => 'Full-Stack Developer', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2022-06-13', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2022-008', 'nama_lengkap' => 'Eko Prasetyo', 'email' => 'eko.prasetyo@company.com', 'no_telepon' => '081234560008', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'PPIC', 'jabatan' => 'Staff PPIC', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2022-09-05', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2023-009', 'nama_lengkap' => 'Nurul Hidayah', 'email' => 'nurul.hidayah@company.com', 'no_telepon' => '081234560009', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'Quality Control', 'jabatan' => 'Staff Quality Assurance', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2023-01-09', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2023-010', 'nama_lengkap' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@company.com', 'no_telepon' => '081234560010', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Operator Stamping', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2023-03-20', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2023-011', 'nama_lengkap' => 'Wahyu Ramadhan', 'email' => 'wahyu.ramadhan@company.com', 'no_telepon' => '081234560011', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Engineering', 'jabatan' => 'Maintenance Technician', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2023-05-08', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2023-012', 'nama_lengkap' => 'Putri Wulandari', 'email' => 'putri.wulandari@company.com', 'no_telepon' => '081234560012', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'Finance', 'jabatan' => 'Tax Specialist', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2023-07-17', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2023-013', 'nama_lengkap' => 'Arif Hidayat', 'email' => 'arif.hidayat@company.com', 'no_telepon' => '081234560013', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Leader Line A', 'status_pegawai' => 'Tetap', 'tanggal_masuk' => '2023-10-02', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2024-014', 'nama_lengkap' => 'Bagus Setiawan', 'email' => 'bagus.setiawan@company.com', 'no_telepon' => '081234560014', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Operator Welding', 'status_pegawai' => 'Kontrak', 'tanggal_masuk' => '2024-02-12', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2024-015', 'nama_lengkap' => 'Intan Permata', 'email' => 'intan.permata@company.com', 'no_telepon' => '081234560015', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'PPIC', 'jabatan' => 'Admin Warehouse', 'status_pegawai' => 'Kontrak', 'tanggal_masuk' => '2024-04-01', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2024-016', 'nama_lengkap' => 'Rizky Maulana', 'email' => 'rizky.maulana@company.com', 'no_telepon' => '081234560016', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Quality Control', 'jabatan' => 'QC Incoming', 'status_pegawai' => 'Kontrak', 'tanggal_masuk' => '2024-06-10', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2024-017', 'nama_lengkap' => 'Yoga Permana', 'email' => 'yoga.permana@company.com', 'no_telepon' => '081234560017', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Engineering', 'jabatan' => 'Junior Electrical Engineer', 'status_pegawai' => 'Kontrak', 'tanggal_masuk' => '2024-08-19', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2024-018', 'nama_lengkap' => 'Laila Rahmawati', 'email' => 'laila.rahmawati@company.com', 'no_telepon' => '081234560018', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'HRD & GA', 'jabatan' => 'Staff Recruitment', 'status_pegawai' => 'Kontrak', 'tanggal_masuk' => '2024-11-04', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2025-019', 'nama_lengkap' => 'Taufik Ismail', 'email' => 'taufik.ismail@company.com', 'no_telepon' => '081234560019', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Operator Assembly', 'status_pegawai' => 'Kontrak', 'tanggal_masuk' => '2025-02-03', 'status_aktif' => 'Nonaktif'],
            ['nip' => 'EMP-2025-020', 'nama_lengkap' => 'Nabila Azzahra', 'email' => 'nabila.azzahra@company.com', 'no_telepon' => '081234560020', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'PPIC', 'jabatan' => 'Material Planner', 'status_pegawai' => 'Kontrak', 'tanggal_masuk' => '2025-05-12', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2025-021', 'nama_lengkap' => 'Irfan Hakim', 'email' => 'irfan.hakim@company.com', 'no_telepon' => '081234560021', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Quality Control', 'jabatan' => 'QC Outgoing', 'status_pegawai' => 'Kontrak', 'tanggal_masuk' => '2025-09-01', 'status_aktif' => 'Nonaktif'],
            ['nip' => 'EMP-2026-022', 'nama_lengkap' => 'Galih Pratama', 'email' => 'galih.pratama@company.com', 'no_telepon' => '081234560022', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'IT', 'jabatan' => 'IT Support Intern', 'status_pegawai' => 'Magang', 'tanggal_masuk' => '2026-08-03', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2026-023', 'nama_lengkap' => 'Salsabila Putri', 'email' => 'salsabila.putri@company.com', 'no_telepon' => '081234560023', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'Engineering', 'jabatan' => 'Engineering Intern', 'status_pegawai' => 'Magang', 'tanggal_masuk' => '2026-09-07', 'status_aktif' => 'Aktif'],
            ['nip' => 'EMP-2026-024', 'nama_lengkap' => 'Reza Kurniawan', 'email' => 'reza.kurniawan@company.com', 'no_telepon' => '081234560024', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Production Intern', 'status_pegawai' => 'Magang', 'tanggal_masuk' => '2026-10-05', 'status_aktif' => 'Aktif'],
        ];

        foreach ($data as $item) {
            Pegawai::create($item);
        }
    }
}