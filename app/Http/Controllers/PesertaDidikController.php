<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidik;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PesertaDidikController extends Controller
{
    public function index(Request $request)
    {
        $title = "Daftar Peserta Didik";
        $rombels = PesertaDidik::distinct()->whereNotNull('rombel_saat_ini')->orderBy('rombel_saat_ini', 'asc')->pluck('rombel_saat_ini');

        $query = PesertaDidik::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nisn', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('rombel')) {
            $query->where('rombel_saat_ini', $request->rombel);
        }

        // Urutkan berdasarkan yang terbaru masuk
        $pesertaDidiks = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('peserta-didik.index', compact('title', 'pesertaDidiks', 'rombels'));
    }

    public function show($id)
    {
        $pesertaDidik = PesertaDidik::findOrFail($id);
        return view('peserta-didik.show', compact('pesertaDidik'));
    }

    /**
     * MENAMPILKAN FORM TAMBAH DATA
     */
    public function create()
    {
        $title = "Tambah Peserta Didik";
        return view('peserta-didik.create', compact('title'));
    }

    /**
     * MENYIMPAN DATA BARU DARI FORM
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nisn' => 'required|string|max:50',
            'jk'   => 'required|in:L,P',
        ]);

        $data = $request->all();

        if (!empty($data['tanggal_lahir'])) {
            $data['tanggal_lahir'] = $this->parseDate($data['tanggal_lahir']);
        }

        // Cek apakah NISN duplikat
        $data['is_duplicate'] = PesertaDidik::where('nisn', trim($data['nisn']))->exists();

        PesertaDidik::create($data);

        return redirect()->route('peserta-didik.index')
                         ->with('success', 'Data peserta didik ' . $request->nama . ' berhasil ditambahkan!');
    }

    /**
     * FUNGSI EDIT DINAMIS (Mendeteksi Admin atau Publik)
     */
    public function edit($id)
    {
        $pesertaDidik = PesertaDidik::findOrFail($id);
        $title = "Edit Data: " . $pesertaDidik->nama;

        // Cek apakah user login sebagai admin ATAU mengakses via prefix admin
        if (Auth::guard('admin')->check() || request()->is('admin/*')) {
            return view('peserta-didik.edit-admin', compact('pesertaDidik', 'title'));
        }

        // Jika bukan admin, tampilkan form edit publik/pegawai
        return view('peserta-didik.edit', compact('pesertaDidik', 'title'));
    }

    /**
     * MENYIMPAN PERUBAHAN DATA (UPDATE)
     */
    public function update(Request $request, $id)
    {
        $pesertaDidik = PesertaDidik::findOrFail($id);
        $data = $request->all();
        
        if(!empty($data['tanggal_lahir'])) {
            $data['tanggal_lahir'] = $this->parseDate($data['tanggal_lahir']);
        }

        // Cek duplikasi NISN jika NISN diubah
        if (isset($data['nisn']) && trim($data['nisn']) !== $pesertaDidik->nisn) {
            $data['is_duplicate'] = PesertaDidik::where('nisn', trim($data['nisn']))
                                                ->where('id', '!=', $id)
                                                ->exists();
        }

        $pesertaDidik->update($data);

        // Redirect kembali ke show dengan pesan sukses
        return redirect()->route('peserta-didik.show', $id)
                         ->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * IMPORT DATA DARI CSV DAPODIK
     */
    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,txt|max:10240']);

        $file = $request->file('file');
        $fileHandle = fopen($file->getRealPath(), 'r');
        
        $firstLine = fgets($fileHandle);
        $delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';
        rewind($fileHandle);

        for ($i = 0; $i < 5; $i++) { fgetcsv($fileHandle, 0, $delimiter); }

        $count = 0;
        $dupCount = 0;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($fileHandle, 0, $delimiter)) !== FALSE) {
                if (empty($row[1])) continue;

                $nisn = trim($row[4]);
                $isDuplicate = PesertaDidik::where('nisn', $nisn)->exists();
                if($isDuplicate) $dupCount++;

                PesertaDidik::create([
                    'nama'                      => trim($row[1]),
                    'nipd'                      => trim($row[2]),
                    'jk'                        => substr(strtoupper(trim($row[3])), 0, 1),
                    'nisn'                      => $nisn,
                    'tempat_lahir'              => trim($row[5]),
                    'tanggal_lahir'             => $this->parseDate($row[6]),
                    'nik'                       => trim($row[7]),
                    'agama'                     => trim($row[8]),
                    'alamat'                    => trim($row[9]),
                    'rt'                        => trim($row[10]),
                    'rw'                        => trim($row[11]),
                    'dusun'                     => trim($row[12]),
                    'kelurahan'                 => trim($row[13]),
                    'kecamatan'                 => trim($row[14]),
                    'kode_pos'                  => trim($row[15]),
                    'jenis_tinggal'             => trim($row[16]),
                    'alat_transportasi'         => trim($row[17]),
                    'telepon'                   => trim($row[18]),
                    'hp'                        => trim($row[19]),
                    'email'                     => trim($row[20]),
                    'skhun'                     => trim($row[21]),
                    'penerima_kps'              => trim($row[22]),
                    'no_kps'                    => trim($row[23]),
                    'nama_ayah'                 => trim($row[24]),
                    'tahun_lahir_ayah'          => trim($row[25]),
                    'pendidikan_ayah'           => trim($row[26]),
                    'pekerjaan_ayah'            => trim($row[27]),
                    'penghasilan_ayah'          => trim($row[28]),
                    'nik_ayah'                  => trim($row[29]),
                    'nama_ibu'                  => trim($row[30]),
                    'tahun_lahir_ibu'           => trim($row[31]),
                    'pendidikan_ibu'            => trim($row[32]),
                    'pekerjaan_ibu'             => trim($row[33]),
                    'penghasilan_ibu'           => trim($row[34]),
                    'nik_ibu'                   => trim($row[35]),
                    'nama_wali'                 => trim($row[36]),
                    'tahun_lahir_wali'          => trim($row[37]),
                    'pendidikan_wali'           => trim($row[38]),
                    'pekerjaan_wali'            => trim($row[39]),
                    'penghasilan_wali'          => trim($row[40]),
                    'nik_wali'                  => trim($row[41]),
                    'rombel_saat_ini'           => trim($row[42]),
                    'no_peserta_un'             => trim($row[43]),
                    'no_seri_ijazah'            => trim($row[44]),
                    'penerima_kip'              => trim($row[45]),
                    'nomor_kip'                 => trim($row[46]),
                    'nama_di_kip'               => trim($row[47]),
                    'nomor_kks'                 => trim($row[48]),
                    'no_registrasi_akta_lahir'  => trim($row[49]),
                    'bank'                      => trim($row[50]),
                    'nomor_rekening_bank'       => trim($row[51]),
                    'rekening_atas_nama'        => trim($row[52]),
                    'layak_pip'                 => trim($row[53]),
                    'alasan_layak_pip'          => trim($row[54]),
                    'kebutuhan_khusus'          => trim($row[55]),
                    'sekolah_asal'              => trim($row[56]),
                    'anak_ke'                   => trim($row[57]),
                    'lintang'                   => trim($row[58]),
                    'bujur'                     => trim($row[59]),
                    'no_kk'                     => trim($row[60]),
                    'berat_badan'               => trim($row[61]),
                    'tinggi_badan'              => trim($row[62]),
                    'lingkar_kepala'            => trim($row[63]),
                    'jumlah_saudara_kandung'    => trim($row[64]),
                    'jarak_rumah_ke_sekolah'    => trim($row[65]),
                    'is_duplicate'              => $isDuplicate,
                ]);

                $count++;
            }

            if ($dupCount > 0) {
                Notifikasi::create([
                    'judul' => '⚠️ Duplikat Terdeteksi',
                    'pesan' => "Import berhasil. Ada $dupCount data baru yang NISN-nya sama dengan data lama.",
                    'is_read' => false
                ]);
            }

            DB::commit();
            fclose($fileHandle);
            return redirect()->back()->with('success', "Berhasil! $count data masuk (Termasuk $dupCount duplikat).");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    private function parseDate($date) {
        if (empty($date) || $date == '-') return null;
        try {
            return Carbon::parse(str_replace('/', '-', trim($date)))->format('Y-m-d');
        } catch (\Exception $e) { return null; }
    }

    public function destroy($id) {
        PesertaDidik::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}