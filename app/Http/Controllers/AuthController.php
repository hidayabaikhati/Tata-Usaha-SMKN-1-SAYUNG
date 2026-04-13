<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Guru;
use App\Models\TenagaPendidik;
use App\Models\Admin;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LOGIN PEGAWAI (GURU & TENDIK)
    |--------------------------------------------------------------------------
    */
    public function loginEmployee()
    {
        return view('auth.login-employee');
    }

    public function processEmployee(Request $request)
    {
        $request->validate([
            'username' => 'required', 
            'password' => 'required' 
        ], [
            'username.required' => 'Nama lengkap wajib diisi.',
            'password.required' => '5 Digit awal NUPTK wajib diisi.'
        ]);

        $inputNama = trim($request->username);
        $inputNuptk = trim($request->password);

        // 1. CEK APAKAH DIA GURU
        $guru = Guru::where('nama', $inputNama)->first();
        if ($guru) {
            $nuptkDb = substr($guru->nuptk, 0, 5);
            if ($inputNuptk === $nuptkDb) {
                Auth::guard('guru')->loginUsingId($guru->id);
                $request->session()->regenerate();
                return redirect()->intended(route('pegawai.dashboard'))
                                 ->with('success', 'Selamat datang, Guru ' . $guru->nama);
            }
            return back()->with('error', '5 Digit NUPTK Guru salah!')->withInput();
        }

        // 2. CEK APAKAH DIA TENDIK
        $tendik = TenagaPendidik::where('nama', $inputNama)->first();
        if ($tendik) {
            $nuptkDb = substr($tendik->nuptk, 0, 5);
            if ($inputNuptk === $nuptkDb) {
                Auth::guard('tendik')->loginUsingId($tendik->id);
                $request->session()->regenerate();
                return redirect()->intended(route('pegawai.dashboard'))
                                 ->with('success', 'Selamat datang, Tendik ' . $tendik->nama);
            }
            return back()->with('error', '5 Digit NUPTK Tendik salah!')->withInput();
        }

        // 3. JIKA TIDAK ADA DI KEDUANYA
        return back()->with('error', 'Login gagal. Nama tidak terdaftar di sistem.')->withInput();
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN ADMIN
    |--------------------------------------------------------------------------
    */
    public function loginAdmin()
    {
        return view('auth.login-admin');
    }

    public function processAdmin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->with('error', 'Username atau password admin salah.')->withInput();
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT LOGIC
    |--------------------------------------------------------------------------
    */
    public function logoutPegawai(Request $request)
    {
        // Logout guard mana pun yang sedang aktif
        if (Auth::guard('guru')->check()) { Auth::guard('guru')->logout(); }
        if (Auth::guard('tendik')->check()) { Auth::guard('tendik')->logout(); }
        
        $this->clearSession($request);
        return redirect()->route('pegawai.login');
    }

    public function logoutAdmin(Request $request)
    {
        Auth::guard('admin')->logout();
        $this->clearSession($request);
        return redirect()->route('admin.login');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        Auth::guard('guru')->logout();
        Auth::guard('tendik')->logout();
        Auth::logout();
        $this->clearSession($request);
        return redirect('/');
    }

    private function clearSession(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}