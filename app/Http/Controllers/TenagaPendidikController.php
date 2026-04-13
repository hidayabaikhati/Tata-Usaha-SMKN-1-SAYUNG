<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\TenagaPendidik;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TenagaPendidikController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST DATA
    |--------------------------------------------------------------------------
    */
    public function guru(Request $request)
    {
        return $this->indexData($request, Guru::class, "Daftar Guru SMK NEGERI 1 SAYUNG");
    }

    public function tendik(Request $request)
    {
        return $this->indexData($request, TenagaPendidik::class, "Daftar Tenaga Kependidikan");
    }

    private function indexData(Request $request, $modelClass, $title)
    {
        $query = $modelClass::query();

        // SEARCH
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('nuptk', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        // FILTER
        if ($request->filled('status')) {
            $query->where('status_kepegawaian', $request->status);
        }

        // Urutan: Duplikat baru di atas, lalu data terbaru
        $tendiks = $query->orderBy('is_new_duplicate', 'desc')
                         ->latest()
                         ->paginate(10);

        // CEK DUPLIKAT REALTIME
        $tendiks->getCollection()->transform(function ($item) use ($modelClass) {
            $item->is_duplicate = $this->checkRealtimeDuplicate($item, $modelClass);
            return $item;
        });

        return view('tenaga-pendidik.index', compact('tendiks', 'title'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE & STORE (HANYA ADMIN)
    |--------------------------------------------------------------------------
    */
    public function create(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            abort(403, 'Hanya admin yang boleh menambah data.');
        }

        $isGuru = $request->is('*guru*');
        $title = $isGuru ? 'Tambah Data Guru' : 'Tambah Data Tenaga Kependidikan';

        return view('tenaga-pendidik.create', compact('title', 'isGuru'));
    }

    public function store(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            abort(403, 'Hanya admin yang boleh menyimpan data baru.');
        }

        $isGuru = $request->is('*guru*');
        $modelClass = $isGuru ? Guru::class : TenagaPendidik::class;

        $request->validate([
            'nama' => 'required|string|max:255',
            'jk' => 'required|in:L,P',
            'email' => 'nullable|email'
        ]);

        $data = $request->all();
        
        // Pengecekan Duplikat
        $isDuplicate = $modelClass::where('nama', trim($request->nama))->exists();
        $data['is_new_duplicate'] = $isDuplicate;

        $modelClass::create($data);

        $redirectUrl = $isGuru ? url('/guru') : url('/tenaga-kependidikan');
        return redirect($redirectUrl)->with('success', 'Data berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW (DETAIL)
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $isGuru = request()->is('*guru*');
        $modelClass = $isGuru ? Guru::class : TenagaPendidik::class;

        $item = $modelClass::findOrFail($id);
        $title = "Detail Data";

        if ($item->is_new_duplicate) {
            $item->update(['is_new_duplicate' => false]);
        }

        return view('tenaga-pendidik.show', compact('item','title','isGuru'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT FULL / EDIT ADMIN (ADMIN & PEMILIK DATA)
    |--------------------------------------------------------------------------
    */
    public function editAdmin($id)
    {
        $isGuru = request()->is('*guru*');
        $modelClass = $isGuru ? Guru::class : TenagaPendidik::class;

        $item = $modelClass::findOrFail($id);
        $title = "Edit Data Lengkap : " . $item->nama;

        // Cek Hak Akses
        $isAdmin = Auth::guard('admin')->check();
        
        $loggedInUserId = null;
        if(Auth::guard('guru')->check()) $loggedInUserId = Auth::guard('guru')->id();
        elseif(Auth::guard('tendik')->check()) $loggedInUserId = Auth::guard('tendik')->id();
        
        // Cek apakah yang login adalah pemilik data itu sendiri
        $isPemilik = ($isGuru && Auth::guard('guru')->check() && $item->id == $loggedInUserId) || 
                     (!$isGuru && Auth::guard('tendik')->check() && $item->id == $loggedInUserId);

        if (!$isAdmin && !$isPemilik) {
            abort(403, 'Akses ditolak. Anda tidak berhak mengedit full data ini.');
        }

        return view('tenaga-pendidik.edit-admin', compact('item','title','isGuru'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT TERBATAS (PUBLIK / PEGAWAI LAIN)
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $isGuru = request()->is('*guru*');
        $modelClass = $isGuru ? Guru::class : TenagaPendidik::class;

        $item = $modelClass::findOrFail($id);
        $title = "Edit Data Terbatas : ".$item->nama;

        // Jika Admin yang login, arahkan langsung ke edit full
        if (Auth::guard('admin')->check()) {
            return redirect()->route(($isGuru ? 'guru' : 'tenaga-kependidikan') . '.edit-admin', $id);
        }

        return view('tenaga-pendidik.edit', compact('item','title','isGuru'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $isGuru = request()->is('*guru*');
        $modelClass = $isGuru ? Guru::class : TenagaPendidik::class;
        $item = $modelClass::findOrFail($id);

        // Validasi dasar (bisa ditambahkan sesuai kebutuhan edit-admin)
        $request->validate([
            'nama'=>'required|string|max:255',
            'email'=>'nullable|email'
        ]);

        $item->update($request->all());

        $redirectUrl = $isGuru ? url('/guru') : url('/tenaga-kependidikan');
        return redirect($redirectUrl)->with('success', 'Data berhasil diupdate');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE (HANYA ADMIN)
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        if (!Auth::guard('admin')->check()) {
            abort(403, 'Akses Ilegal: Hanya Admin yang memiliki wewenang untuk menghapus data.');
        }

        $isGuru = request()->is('*guru*');
        $modelClass = $isGuru ? Guru::class : TenagaPendidik::class;
        $item = $modelClass::findOrFail($id);

        $item->delete();
        return back()->with('success','Data berhasil dihapus');
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT CSV (PUBLIK BEBAS)
    |--------------------------------------------------------------------------
    */
    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,txt']);

        $isGuru = $request->is('*guru*');
        $modelClass = $isGuru ? Guru::class : TenagaPendidik::class;

        $file = fopen($request->file('file')->getRealPath(), 'r');
        fgetcsv($file); // Skip header

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($file)) !== false) {
                $namaRaw = trim($row[1] ?? '');
                if (empty($namaRaw) || strtolower($namaRaw) === 'nama') continue;

                $isDuplicate = $modelClass::where('nama', $namaRaw)->exists();
                $dataToInsert = $this->mapCsvRow($row);
                $dataToInsert['is_new_duplicate'] = $isDuplicate;

                $modelClass::create($dataToInsert);
            }
            DB::commit();
            fclose($file);
            return back()->with('success','Import berhasil');
        } catch (\Exception $e) {
            DB::rollBack();
            if (is_resource($file)) fclose($file);
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

  
    private function mapCsvRow($row)
    {
        $jkRaw = strtolower(trim($row[3] ?? ''));
        $jk = (str_starts_with($jkRaw, 'l')) ? 'L' : 'P';

        return [
            'nama' => trim($row[1] ?? ''),
            'nuptk' => $this->cleanNumber($row[2] ?? null),
            'jk' => $jk,
            'tempat_lahir' => trim($row[4] ?? null),
            'tanggal_lahir' => $this->parseDate($row[5] ?? null),
            'nip' => $this->cleanNumber($row[6] ?? null),
            'status_kepegawaian' => trim($row[7] ?? null),
            'jenis_ptk' => trim($row[8] ?? null),
            'agama' => trim($row[9] ?? null),
            'alamat_jalan' => trim($row[10] ?? null),
            'rt' => trim($row[11] ?? '0'),
            'rw' => trim($row[12] ?? '0'),
            'nama_dusun' => trim($row[13] ?? null),
            'desa_kelurahan' => trim($row[14] ?? null),
            'kecamatan' => trim($row[15] ?? null),
            'kode_pos' => trim($row[16] ?? null),
            'telepon' => trim($row[17] ?? null),
            'hp' => trim($row[18] ?? null),
            'email' => trim($row[19] ?? null),
            'tugas_tambahan' => trim($row[20] ?? null),
            'sk_cpns' => trim($row[21] ?? null),
            'tanggal_cpns' => $this->parseDate($row[22] ?? null),
            'sk_pengangkatan' => trim($row[23] ?? null),
            'tmt_pengangkatan' => $this->parseDate($row[24] ?? null),
            'lembaga_pengangkatan' => trim($row[25] ?? null),
            'pangkat_golongan' => trim($row[26] ?? null),
            'sumber_gaji' => trim($row[27] ?? null),
            'nama_ibu_kandung' => trim($row[28] ?? null),
            'status_perkawinan' => trim($row[29] ?? null),
            'nama_suami_istri' => trim($row[30] ?? null),
            'nip_suami_istri' => trim($row[31] ?? null),
            'pekerjaan_suami_istri' => trim($row[32] ?? null),
            'tmt_pns' => $this->parseDate($row[33] ?? null),
            'lisensi_kepsek' => trim($row[34] ?? 'Tidak'),
            'diklat_kepengawasan' => trim($row[35] ?? 'Tidak'),
            'keahlian_braille' => trim($row[36] ?? 'Tidak'),
            'keahlian_bahasa_isyarat' => trim($row[37] ?? 'Tidak'),
            'npwp' => $this->cleanNumber($row[38] ?? null),
            'nama_wajib_pajak' => trim($row[39] ?? null),
            'kewarganegaraan' => trim($row[40] ?? 'Indonesia'),
            'bank' => trim($row[41] ?? null),
            'nomor_rekening' => trim($row[42] ?? null),
            'rekening_atas_nama' => trim($row[43] ?? null),
            'nik' => $this->cleanNumber($row[44] ?? null),
            'no_kk' => $this->cleanNumber($row[45] ?? null),
            'karpeg' => trim($row[46] ?? null),
            'karis_karsu' => trim($row[47] ?? null),
            'lintang' => trim($row[48] ?? null),
            'bujur' => trim($row[49] ?? null),
            'nuks' => trim($row[50] ?? null),
        ];
    }

    private function checkRealtimeDuplicate($item, $modelClass)
    {
        return $modelClass::where('id', '<', $item->id)
            ->where('nama', $item->nama)
            ->exists();
    }

    private function cleanNumber($value)
    {
        if (empty(trim($value ?? ''))) return null;
        return preg_replace('/[^0-9]/', '', $value);
    }

    private function parseDate($value)
    {
        if (empty(trim($value ?? ''))) return null;
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null; 
        }
    }
}