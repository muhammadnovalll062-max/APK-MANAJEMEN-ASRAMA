<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\Kamar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PenghuniController extends Controller
{
    /**
     * Tampilkan daftar penghuni
     */
    public function index()
    {
        $data = Penghuni::with(['kamar'])->get();
        return view('penghuni.index', compact('data'));
    }

    /**
     * Form tambah penghuni
     */
    public function create()
    {
        // Ambil semua kamar + jumlah penghuni
        $kamar = Kamar::withCount('penghuni')->get();

        return view('penghuni.create', compact('kamar'));
    }

    /**
     * Simpan penghuni + buat user otomatis
     */
    public function store(Request $request)
    {
        // 1️⃣ VALIDASI (hapus unique di users)
        $request->validate([
            'nama_lengkap' => 'required|max:100',
            'email'        => 'required|email',
            'jenis_kelamin'=> 'required',
            'asal_daerah'  => 'required|max:100',
            'no_hp'        => 'required|max:15',
            'tgl_masuk'    => 'required|date',
            'id_kamar'     => 'required|numeric',
        ]);

        // 2️⃣ CEK KAPASITAS KAMAR
        $kamar = Kamar::withCount('penghuni')->findOrFail($request->id_kamar);

        if ($kamar->penghuni_count >= $kamar->capacity) {
            return back()->withErrors([
                'id_kamar' => 'Kamar sudah penuh!'
            ])->withInput();
        }

        $passwordDefault = 'asrama123'; // password default
        $isNewUser = false;

        // 3️⃣ CEK USER DULU
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            $isNewUser = true;

            $user = User::create([
                'name'     => $request->nama_lengkap,
                'email'    => $request->email,
                'password' => Hash::make($passwordDefault),
                'id_role'  => 1, // role penghuni
            ]);
        }

        // 4️⃣ SIMPAN DATA PENGHUNI + HUBUNGKAN KE USER
        $penghuni = Penghuni::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email, // optional, bisa hapus kalau mau referensi pakai relasi
            'jenis_kelamin'=> $request->jenis_kelamin,
            'asal_daerah'  => $request->asal_daerah,
            'no_hp'        => $request->no_hp,
            'tgl_masuk'    => $request->tgl_masuk,
            'id_kamar'     => $request->id_kamar,
            'id_user'      => $user->id,
        ]);

        // 5️⃣ NOTIFIKASI BERBEDA
        if ($isNewUser) {
            return redirect()->route('penghuni.index')->with([
                'success' => 'Penghuni & user baru berhasil dibuat!',
                'password_default' => $passwordDefault,
                'email_login' => $request->email,
            ]);
        } else {
            return redirect()->route('penghuni.index')->with([
                'info' => 'Penghuni berhasil dihubungkan ke user yang sudah ada.',
            ]);
        }
    }


    /**
     * Form edit penghuni
     */
    public function edit($id_penghuni)
    {
        $penghuni = Penghuni::findOrFail($id_penghuni);
        $kamars = Kamar::all();

        return view('penghuni.edit', compact('penghuni', 'kamars'));
    }

    /**
     * Update data penghuni
     */
    public function update(Request $request, $id_penghuni)
    {
        $request->validate([
            'nama_lengkap' => 'required|max:100',
            'jenis_kelamin'=> 'required',
            'asal_daerah'  => 'required|max:100',
            'no_hp'        => 'required|max:15',
            'tgl_masuk'    => 'required|date',
            'id_kamar'     => 'required|numeric',
        ]);

        $penghuni = Penghuni::findOrFail($id_penghuni);

        // Cek jika pindah kamar
        if ($penghuni->id_kamar != $request->id_kamar) {
            $kamarBaru = Kamar::withCount('penghuni')->findOrFail($request->id_kamar);

            if ($kamarBaru->penghuni_count >= $kamarBaru->capacity) {
                return back()->withErrors([
                    'id_kamar' => 'Kamar sudah penuh!'
                ]);
            }
        }

        $penghuni->update($request->except(['email'])); // email login tidak diubah di sini

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    /**
     * Hapus penghuni
     */
    public function destroy($id_penghuni)
    {
        $penghuni = Penghuni::findOrFail($id_penghuni);

        // Optional: hapus user login juga
        if ($penghuni->user) {
            $penghuni->user->delete();
        }

        $penghuni->delete();

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil dihapus.');
    }
}
