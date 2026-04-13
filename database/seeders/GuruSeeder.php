<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('seeders/guru.csv');

        if (!file_exists($file)) {
            $this->command->error("File guru.csv tidak ditemukan!");
            return;
        }

        $handle = fopen($file, 'r');

        // Skip header
        for ($i = 0; $i < 5; $i++) {
            fgetcsv($handle);
        }

        $jumlah = 0;

        while (($row = fgetcsv($handle, 10000, ",")) !== false) {

            // Lewati jika nama kosong
            if (!isset($row[1]) || trim($row[1]) == '') {
                continue;
            }

            // Hindari data double
            if (Guru::where('nama', trim($row[1]))->exists()) {
                continue;
            }

            Guru::create([

                'nama' => trim($row[1]),
                'nuptk' => $this->clean($row[2] ?? null),
                'jk' => trim($row[3] ?? null),

                'tempat_lahir' => trim($row[4] ?? null),
                'tanggal_lahir' => $this->formatTanggal($row[5] ?? null),

                'nip' => $this->clean($row[6] ?? null),

                'status_kepegawaian' => trim($row[7] ?? null),
                'jenis_ptk' => trim($row[8] ?? null),
                'agama' => trim($row[9] ?? null),

                'alamat_jalan' => trim($row[10] ?? null),
                'rt' => trim($row[11] ?? null),
                'rw' => trim($row[12] ?? null),
                'nama_dusun' => trim($row[13] ?? null),
                'desa_kelurahan' => trim($row[14] ?? null),
                'kecamatan' => trim($row[15] ?? null),
                'kode_pos' => trim($row[16] ?? null),

                'telepon' => trim($row[17] ?? null),
                'hp' => $this->clean($row[18] ?? null),
                'email' => trim($row[19] ?? null),

                'tugas_tambahan' => trim($row[20] ?? null),
                'sk_cpns' => trim($row[21] ?? null),
                'tanggal_cpns' => $this->formatTanggal($row[22] ?? null),

                'sk_pengangkatan' => trim($row[23] ?? null),
                'tmt_pengangkatan' => $this->formatTanggal($row[24] ?? null),
                'lembaga_pengangkatan' => trim($row[25] ?? null),

                'pangkat_golongan' => trim($row[26] ?? null),
                'sumber_gaji' => trim($row[27] ?? null),

                'nama_ibu_kandung' => trim($row[28] ?? null),
                'status_perkawinan' => trim($row[29] ?? null),

                'nama_suami_istri' => trim($row[30] ?? null),
                'nip_suami_istri' => $this->clean($row[31] ?? null),
                'pekerjaan_suami_istri' => trim($row[32] ?? null),

                'tmt_pns' => $this->formatTanggal($row[33] ?? null),

                'npwp' => $this->clean($row[38] ?? null),

                'nik' => $this->clean($row[44] ?? null),
                'no_kk' => $this->clean($row[45] ?? null),
                'karpeg' => $this->clean($row[46] ?? null),
                'karis_karsu' => $this->clean($row[47] ?? null),

                'lintang' => trim($row[48] ?? null),
                'bujur' => trim($row[49] ?? null),

                'nuks' => trim($row[50] ?? null),
            ]);

            $jumlah++;
        }

        fclose($handle);

        $this->command->info("Berhasil import $jumlah guru");
    }

    /*
    Membersihkan angka scientific Excel
    */
    private function clean($value)
    {
        if (!$value) return null;

        $value = trim($value);

        if (is_numeric($value)) {
            return sprintf('%.0f', $value);
        }

        return $value;
    }

    /*
    Format tanggal
    */
    private function formatTanggal($value)
    {
        if (!$value) return null;

        $value = trim($value);

        if ($value == '-' || $value == '') {
            return null;
        }

        try {
            return date('Y-m-d', strtotime($value));
        } catch (\Exception $e) {
            return null;
        }
    }
}