<?php

namespace App\Imports;

use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;

class TenagaPendidikImport implements ToModel
{
    private $modelClass;

    public function __construct($modelClass)
    {
        $this->modelClass = $modelClass;
    }

    public function model(array $row)
    {
        // Skip header
        if (!isset($row[1]) || $row[1] == 'Nama') {
            return null;
        }

        $nip   = $this->cleanNumber($row[6] ?? null);
        $nik   = $this->cleanNumber($row[44] ?? null);
        $nuptk = $this->cleanNumber($row[2] ?? null);

        // cek duplikat
        $exists = $this->modelClass::where(function ($q) use ($nip,$nik,$nuptk) {

            if($nip)   $q->orWhere('nip',$nip);
            if($nik)   $q->orWhere('nik',$nik);
            if($nuptk) $q->orWhere('nuptk',$nuptk);

        })->first();

        if ($exists) {
            return null;
        }

        return new $this->modelClass([

            'nama'                    => trim($row[1]),
            'nuptk'                   => $nuptk,
            'jk'                      => trim($row[3] ?? 'L'),
            'tempat_lahir'            => trim($row[4] ?? null),
            'tanggal_lahir'           => $this->parseDate($row[5] ?? null),
            'nip'                     => $nip,
            'status_kepegawaian'      => trim($row[7] ?? null),
            'jenis_ptk'               => trim($row[8] ?? null),
            'agama'                   => trim($row[9] ?? null),

            'alamat_jalan'            => trim($row[10] ?? null),
            'rt'                      => trim($row[11] ?? '0'),
            'rw'                      => trim($row[12] ?? '0'),
            'nama_dusun'              => trim($row[13] ?? null),
            'desa_kelurahan'          => trim($row[14] ?? null),
            'kecamatan'               => trim($row[15] ?? null),
            'kode_pos'                => trim($row[16] ?? null),

            'telepon'                 => trim($row[17] ?? null),
            'hp'                      => trim($row[18] ?? null),
            'email'                   => trim($row[19] ?? null),

            'tugas_tambahan'          => trim($row[20] ?? null),

            'sk_cpns'                 => trim($row[21] ?? null),
            'tanggal_cpns'            => $this->parseDate($row[22] ?? null),

            'sk_pengangkatan'         => trim($row[23] ?? null),
            'tmt_pengangkatan'        => $this->parseDate($row[24] ?? null),
            'lembaga_pengangkatan'    => trim($row[25] ?? null),

            'pangkat_golongan'        => trim($row[26] ?? null),
            'sumber_gaji'             => trim($row[27] ?? null),

            'nama_ibu_kandung'        => trim($row[28] ?? null),

            'status_perkawinan'       => trim($row[29] ?? null),
            'nama_suami_istri'        => trim($row[30] ?? null),
            'nip_suami_istri'         => trim($row[31] ?? null),
            'pekerjaan_suami_istri'   => trim($row[32] ?? null),

            'tmt_pns'                 => $this->parseDate($row[33] ?? null),

            'lisensi_kepsek'          => trim($row[34] ?? 'Tidak'),
            'diklat_kepengawasan'     => trim($row[35] ?? 'Tidak'),

            'keahlian_braille'        => trim($row[36] ?? 'Tidak'),
            'keahlian_bahasa_isyarat' => trim($row[37] ?? 'Tidak'),

            'npwp'                    => trim($row[38] ?? null),
            'nama_wajib_pajak'        => trim($row[39] ?? null),

            'kewarganegaraan'         => trim($row[40] ?? 'Indonesia'),

            'bank'                    => trim($row[41] ?? null),
            'nomor_rekening'          => trim($row[42] ?? null),
            'rekening_atas_nama'      => trim($row[43] ?? null),

            'nik'                     => $nik,
            'no_kk'                   => $this->cleanNumber($row[45] ?? null),

            'karpeg'                  => trim($row[46] ?? null),
            'karis_karsu'             => trim($row[47] ?? null),

            'lintang'                 => trim($row[48] ?? null),
            'bujur'                   => trim($row[49] ?? null),

            'nuks'                    => trim($row[50] ?? null),

        ]);
    }

    private function cleanNumber($value)
    {
        if(!$value) return null;

        if(stripos($value,'E+') !== false){
            $value = number_format((float)$value,0,'','');
        }

        return preg_replace('/[^0-9]/','',$value);
    }

    private function parseDate($date)
    {
        if(!$date) return null;

        try{
            return Carbon::parse($date)->format('Y-m-d');
        }catch(\Exception $e){
            return null;
        }
    }
}