<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PesertaDidik;

class PesertaDidikSeeder extends Seeder
{
    public function run(): void
    {
        $file_path = database_path('seeders/daftar_pd.csv');

        if (!file_exists($file_path)) {
            $this->command->error("File tidak ditemukan di: $file_path");
            return;
        }

        $file = fopen($file_path, 'r');

        // Lewati metadata/header
        for ($i = 0; $i < 5; $i++) {
            fgetcsv($file);
        }

        $count = 0;

        $clean = function ($data) {
            return isset($data) ? trim((string)$data) : null;
        };

        $this->command->info("Memproses data peserta didik...");

        while (($row = fgetcsv($file, 10000, ",")) !== false) {

            if (!empty($row[1])) {

                PesertaDidik::create([

                    // DATA SISWA
                    'nama' => $clean($row[1]),
                    'nipd' => $clean($row[2]),
                    'jk' => $clean($row[3]),
                    'nisn' => $clean($row[4]),
                    'tempat_lahir' => $clean($row[5]),
                    'tanggal_lahir' => $clean($row[6]),
                    'nik' => $clean($row[7]),
                    'agama' => $clean($row[8]),

                    // ALAMAT
                    'alamat' => $clean($row[9]),
                    'rt' => $clean($row[10]),
                    'rw' => $clean($row[11]),
                    'dusun' => $clean($row[12]),
                    'kelurahan' => $clean($row[13]),
                    'kecamatan' => $clean($row[14]),
                    'kode_pos' => $clean($row[15]),

                    // DATA TAMBAHAN
                    'jenis_tinggal' => $clean($row[16]),
                    'alat_transportasi' => $clean($row[17]),
                    'telepon' => $clean($row[18]),
                    'hp' => $clean($row[19]),
                    'email' => $clean($row[20]),
                    'skhun' => $clean($row[21]),

                    // KPS
                    'penerima_kps' => $clean($row[22]),
                    'no_kps' => $clean($row[23]),

                    // DATA AYAH
                    'nama_ayah' => $clean($row[24]),
                    'tahun_lahir_ayah' => $clean($row[25]),
                    'pendidikan_ayah' => $clean($row[26]),
                    'pekerjaan_ayah' => $clean($row[27]),
                    'penghasilan_ayah' => $clean($row[28]),
                    'nik_ayah' => $clean($row[29]),

                    // DATA IBU
                    'nama_ibu' => $clean($row[30]),
                    'tahun_lahir_ibu' => $clean($row[31]),
                    'pendidikan_ibu' => $clean($row[32]),
                    'pekerjaan_ibu' => $clean($row[33]),
                    'penghasilan_ibu' => $clean($row[34]),
                    'nik_ibu' => $clean($row[35]),

                    // DATA WALI
                    'nama_wali' => $clean($row[36]),
                    'tahun_lahir_wali' => $clean($row[37]),
                    'pendidikan_wali' => $clean($row[38]),
                    'pekerjaan_wali' => $clean($row[39]),
                    'penghasilan_wali' => $clean($row[40]),
                    'nik_wali' => $clean($row[41]),

                    // DATA SEKOLAH
                    'rombel_saat_ini' => $clean($row[42]),
                    'no_peserta_un' => $clean($row[43]),
                    'no_seri_ijazah' => $clean($row[44]),

                    // KIP
                    'penerima_kip' => $clean($row[45]),
                    'nomor_kip' => $clean($row[46]),
                    'nama_di_kip' => $clean($row[47]),
                    'nomor_kks' => $clean($row[48]),

                    // AKTA
                    'no_registrasi_akta_lahir' => $clean($row[49]),

                    // BANK
                    'bank' => $clean($row[50]),
                    'nomor_rekening_bank' => $clean($row[51]),
                    'rekening_atas_nama' => $clean($row[52]),

                    // PIP
                    'layak_pip' => $clean($row[53]),
                    'alasan_layak_pip' => $clean($row[54]),

                    // TAMBAHAN
                    'kebutuhan_khusus' => $clean($row[55]),
                    'sekolah_asal' => $clean($row[56]),
                    'anak_ke' => $clean($row[57]),

                    // KOORDINAT
                    'lintang' => $clean($row[58]),
                    'bujur' => $clean($row[59]),

                    // KK
                    'no_kk' => $clean($row[60]),

                    // FISIK
                    'berat_badan' => $clean($row[61]),
                    'tinggi_badan' => $clean($row[62]),
                    'lingkar_kepala' => $clean($row[63]),

                    // SAUDARA
                    'jumlah_saudara_kandung' => $clean($row[64]),

                    // JARAK
                    'jarak_rumah_ke_sekolah' => $clean($row[65]),
                ]);

                $count++;
            }
        }

        fclose($file);

        $this->command->info("Selesai! $count data peserta didik berhasil diimpor.");
    }
}