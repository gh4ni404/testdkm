<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PoliklinikSeeder extends Seeder
{
    public function run()
    {
        // Seed Poli
        $poliData = [
            ['nm_poli' => 'Poli Gigi'],
            ['nm_poli' => 'Poli Umum'],
            ['nm_poli' => 'Poli Anak'],
            ['nm_poli' => 'Poli Mata'],
            ['nm_poli' => 'Poli THT'],
        ];

        foreach ($poliData as $poli) {
            $this->db->table('poli')->insert($poli);
        }

        echo "Seeding poli completed.\n";

        // Seed Pasien
        $pasienData = [
            [
                'no_rekam_medis' => '001',
                'nama_pasien'    => 'Iwan Setiawan',
                'NIK'            => '1234567890123456',
            ],
            [
                'no_rekam_medis' => '002',
                'nama_pasien'    => 'Siti Nurhaliza',
                'NIK'            => '2345678901234567',
            ],
            [
                'no_rekam_medis' => '003',
                'nama_pasien'    => 'Budi Santoso',
                'NIK'            => '3456789012345678',
            ],
            [
                'no_rekam_medis' => '004',
                'nama_pasien'    => 'Rina Susanti',
                'NIK'            => '4567890123456789',
            ],
            [
                'no_rekam_medis' => '005',
                'nama_pasien'    => 'Ahmad Fauzi',
                'NIK'            => '5678901234567890',
            ],
        ];

        foreach ($pasienData as $pasien) {
            $this->db->table('pasien')->insert($pasien);
        }

        echo "Seeding pasien completed.\n";

        // Seed Dokter
        $dokterData = [
            [
                'kd_dokter' => 'D001',
                'nm_dokter' => 'Dr. Angga Prasetyo, Sp.Gigi',
                'id_poli'   => 1, // Poli Gigi
            ],
            [
                'kd_dokter' => 'D002',
                'nm_dokter' => 'Dr. Sarah Wijaya, Sp.PD',
                'id_poli'   => 2, // Poli Umum
            ],
            [
                'kd_dokter' => 'D003',
                'nm_dokter' => 'Dr. Dian Permata, Sp.A',
                'id_poli'   => 3, // Poli Anak
            ],
            [
                'kd_dokter' => 'D004',
                'nm_dokter' => 'Dr. Hendra Kusuma, Sp.M',
                'id_poli'   => 4, // Poli Mata
            ],
            [
                'kd_dokter' => 'D005',
                'nm_dokter' => 'Dr. Maya Sari, Sp.THT',
                'id_poli'   => 5, // Poli THT
            ],
        ];

        foreach ($dokterData as $dokter) {
            $this->db->table('dokter')->insert($dokter);
        }

        echo "Seeding dokter completed.\n";

        // Seed Registrasi Pasien
        $registrasiData = [
            [
                'no_rekam_medis' => '001',
                'no_registrasi'  => '001',
                'id_poli_tujuan' => 1,
                'tgl_registrasi' => '2024-01-06',
            ],
            [
                'no_rekam_medis' => '002',
                'no_registrasi'  => '002',
                'id_poli_tujuan' => 2,
                'tgl_registrasi' => '2024-01-06',
            ],
            [
                'no_rekam_medis' => '003',
                'no_registrasi'  => '003',
                'id_poli_tujuan' => 3,
                'tgl_registrasi' => '2024-01-07',
            ],
            [
                'no_rekam_medis' => '004',
                'no_registrasi'  => '001',
                'id_poli_tujuan' => 4,
                'tgl_registrasi' => '2024-01-07',
            ],
            [
                'no_rekam_medis' => '005',
                'no_registrasi'  => '002',
                'id_poli_tujuan' => 5,
                'tgl_registrasi' => '2024-01-08',
            ],
            [
                'no_rekam_medis' => '001',
                'no_registrasi'  => '001',
                'id_poli_tujuan' => 2,
                'tgl_registrasi' => '2024-01-10',
            ],
        ];

        foreach ($registrasiData as $registrasi) {
            $this->db->table('registrasi_pasien')->insert($registrasi);
        }

        echo "Seeding registrasi_pasien completed.\n";

        // Seed Periksa Pasien
        $periksaData = [
            [
                'no_rekam_medis' => '001',
                'kd_dokter'      => 'D001',
                'ket_diagnosa'   => 'Karies gigi, perlu penambalan',
            ],
            [
                'no_rekam_medis' => '002',
                'kd_dokter'      => 'D002',
                'ket_diagnosa'   => 'Batuk dan pilek, diberikan obat antibiotik',
            ],
            [
                'no_rekam_medis' => '003',
                'kd_dokter'      => 'D003',
                'ket_diagnosa'   => 'Demam tinggi, suspect demam berdarah',
            ],
            [
                'no_rekam_medis' => '004',
                'kd_dokter'      => 'D004',
                'ket_diagnosa'   => 'Mata minus, diresepkan kacamata -2.5',
            ],
            [
                'no_rekam_medis' => '005',
                'kd_dokter'      => 'D005',
                'ket_diagnosa'   => 'Radang tenggorokan, diberikan obat kumur',
            ],
            [
                'no_rekam_medis' => '001',
                'kd_dokter'      => 'D002',
                'ket_diagnosa'   => 'Check up rutin, kondisi sehat',
            ],
            [
                'no_rekam_medis' => '002',
                'kd_dokter'      => 'D002',
                'ket_diagnosa'   => 'Hipertensi, perlu kontrol rutin',
            ],
            [
                'no_rekam_medis' => '003',
                'kd_dokter'      => 'D003',
                'ket_diagnosa'   => 'Imunisasi campak',
            ],
        ];

        foreach ($periksaData as $periksa) {
            $this->db->table('periksa_pasien')->insert($periksa);
        }

        echo "Seeding periksa_pasien completed.\n";
        echo "\n";
        echo "====================================\n";
        echo "All seeding completed successfully!\n";
        echo "====================================\n";
        echo "Summary:\n";
        echo "- Poli: " . count($poliData) . " records\n";
        echo "- Pasien: " . count($pasienData) . " records\n";
        echo "- Dokter: " . count($dokterData) . " records\n";
        echo "- Registrasi: " . count($registrasiData) . " records\n";
        echo "- Periksa: " . count($periksaData) . " records\n";
    }
}
