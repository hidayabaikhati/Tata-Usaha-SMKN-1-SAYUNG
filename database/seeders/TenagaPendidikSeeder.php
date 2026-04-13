<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TenagaPendidik;
use Carbon\Carbon;

class TenagaPendidikSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('seeders/tendik.csv');

        if (!file_exists($file)) {
            echo "File CSV tidak ditemukan\n";
            return;
        }

        $handle = fopen($file, 'r');

        // Lewati metadata dapodik (biasanya 5 baris pertama)
        for ($i = 0; $i < 5; $i++) {
            fgetcsv($handle);
        }

        while (($row = fgetcsv($handle, 10000, ",")) !== false) {
            // Pastikan kolom nama ada
            if (empty($row[1])) {
                continue;
            }

            TenagaPendidik::create([
                'nama'                  => $row[1] ?? null,
                'nuptk'                 => $this->fixNumber($row[2] ?? null),
                'jk'                    => $row[3] ?? null,
                'tempat_lahir'          => $row[4] ?? null,
                'tanggal_lahir'         => $this->fixDate($row[5] ?? null),
                'nip'                   => $this->fixNumber($row[6] ?? null),
                'status_kepegawaian'    => $row[7] ?? null,
                'jenis_ptk'             => $row[8] ?? null,
                'agama'                 => $row[9] ?? null,
                'alamat_jalan'          => $row[10] ?? null,
                'rt'                    => $row[11] ?? null,
                'rw'                    => $row[12] ?? null,
                'nama_dusun'            => $row[13] ?? null,
                'desa_kelurahan'        => $row[14] ?? null,
                'kecamatan'             => $row[15] ?? null,
                'kode_pos'              => $row[16] ?? null,
                'telepon'               => $row[17] ?? null,
                'hp'                    => $row[18] ?? null,
                'email'                 => $row[19] ?? null,
                'tugas_tambahan'        => $row[20] ?? null,
                'sk_cpns'               => $row[21] ?? null,
                'tanggal_cpns'          => $this->fixDate($row[22] ?? null),
                'sk_pengangkatan'       => $row[23] ?? null,
                'tmt_pengangkatan'      => $this->fixDate($row[24] ?? null),
                'lembaga_pengangkatan'  => $row[25] ?? null,
                'pangkat_golongan'      => $row[26] ?? null,
                'sumber_gaji'           => $row[27] ?? null,
                'nama_ibu_kandung'      => $row[28] ?? null,
                'status_perkawinan'     => $row[29] ?? null,
                'nama_suami_istri'      => $row[30] ?? null,
                'nip_suami_istri'       => $this->fixNumber($row[31] ?? null),
                'pekerjaan_suami_istri' => $row[32] ?? null,
                'tmt_pns'               => $this->fixDate($row[33] ?? null),
                'lisensi_kepsek'        => $row[34] ?? 'Tidak',
                'diklat_kepengawasan'   => $row[35] ?? 'Tidak',
                'keahlian_braille'      => $row[36] ?? 'Tidak',
                'keahlian_bahasa_isyarat' => $row[37] ?? 'Tidak',
                'npwp'                  => $this->fixNumber($row[38] ?? null),
                'nama_wajib_pajak'      => $row[39] ?? null,
                'kewarganegaraan'       => $row[40] ?: 'ID',
                'bank'                  => $row[41] ?? null,
                'nomor_rekening'        => $this->fixNumber($row[42] ?? null),
                'rekening_atas_nama'    => $row[43] ?? null,
                'nik'                   => $this->fixNumber($row[44] ?? null),
                'no_kk'                 => $this->fixNumber($row[45] ?? null),
                'karpeg'                => $row[46] ?? null,
                'karis_karsu'           => $row[47] ?? null,
                'lintang'               => $row[48] ?? null,
                'bujur'                 => $row[49] ?? null,
                'nuks'                  => $row[50] ?? null,
            ]);
        }

        fclose($handle);
        echo "Import Tenaga Kependidikan selesai\n";
    }

    // Fungsi memperbaiki angka scientific (NIK/NUPTK/NIP)
    private function fixNumber($value)
    {
        $value = trim($value);
        if ($value === '' || $value === null || $value === '-') {
            return null;
        }
        if (stripos($value, 'E+') !== false) {
            return sprintf('%.0f', (float)$value);
        }
        return $value;
    }

    // Fungsi SAKTI untuk memperbaiki error tanggal
    private function fixDate($value)
    {
        $value = trim($value);
        // Jika kosong, strip, atau null, kembalikan NULL (bukan string kosong)
        if ($value === '' || $value === null || $value === '-') {
            return null;
        }

        try {
            // Laravel Carbon akan mencoba menebak format tanggalnya
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}