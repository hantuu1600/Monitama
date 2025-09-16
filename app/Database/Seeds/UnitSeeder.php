<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run()
    {
        $units = [
            'REKTORAT',
            'SENAT UNIVERSITAS',
            'SEKRETARIS UNIVERSITAS',
            'DIREKTORAT PENJAMINAN MUTU WIDYATAMA',
            'IOM (IKATAN ORANGTUA MAHASISWA)',
            'DIREKTORAT MARKETING',
            'KERJASAMA WIDYATAMA',
            'HUMAS UNIVERSITAS WIDYATAMA',
            'BIRO ADMINISTRASI AKADEMIK',
            'BIRO KEMAHASISWAAN',
            'PUSAT KARIR',
            'LEMBAGA SERTIFIKASI PROFESI WIDYATAMA (LSP)',
            'BIRO SUMBER DAYA MANUSIA',
            'BIRO KEUANGAN',
            'BIRO FASILITAS',
            'BIRO TEKNOLOGI KOMUNIKASI DAN INFORMASI',
            'BIRO PERPUSTAKAAN',
            'WAREK BIDANG RESEARCH KERJASAMA DAN PENGEMBANGAN',
            'BIRO PERENCANAAN PENGEMBANGAN DAN INOVASI',
            'BIRO INKOPA',
            'LP2M',
            'FAKULTAS EKONOMI DAN BISNIS',
            'PRODI AKUNTANSI S1',
            'PRODI AKUNTANSI D3',
            'PRODI MANAJEMEN S1',
            'PRODI MANAJEMEN D3',
            'PROGRAM PERDAGANGAN INTERNASIONAL',
            'PROGRAM INTERNASIONAL',
            'FAKULTAS TEKNIK',
            'PRODI TEKNIK INDUSTRI S1',
            'PRODI TEKNIK INFORMATIKA S1',
            'PRODI SISTEM INFORMASI S1',
            'PRODI TEKNIK ELEKTRO S1',
            'PRODI TEKNIK SIPIL S1',
            'PRODI TEKNIK MESIN S1',
            'FAKULTAS ILMU BUDAYA',
            'PRODI BAHASA INGGRIS S1',
            'PRODI BAHASA JEPANG D3',
            'PRODI BAHASA JEPANG S1',
            'FAKULTAS DKV',
            'PRODI DESAIN GRAFIS D4',
            'PRODI MULTIMEDIA D3',
            'SEKOLAH PASCA SARJANA',
            'PROG MAGISTER MANAJEMEN',
            'PROG PPAk',
            'PROG MAGISTER AKUNTANSI',
            'PROG DOKTOR ILMU MANAJEMEN',
            'MAGISTER LINGUISTIK',
            'MAGISTER TEKNIK',
            'FAKULTAS ILMU SOSIAL DAN POLITIK',
            'PROG PERPUSTAKAAN & SAINS',
            'PROG PERFILMAN & TELEVISI',
            'PRODI HUKUM BISNIS'
        ];

        $db = \Config\Database::connect();
        $builder = $db->table('master_unit');

        
        $builder->truncate();

        foreach ($units as $unitName) {
            $builder->insert(['nama_unit' => $unitName]);
        }

        echo count($units) . " data unit berhasil dimasukkan.";
    }
}
