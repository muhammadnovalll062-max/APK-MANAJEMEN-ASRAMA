<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\Role;
use App\Models\Kamar;
use Illuminate\Http\Request;

class PenghuniController extends Controller
{
    public function index()
    {
        $data = Penghuni::with(['role', 'kamar'])->get();
        return view('penghuni.index', compact('data'));
    }

    public function create()
    {
        // ambil semua role
        $roles = Role::all();
        // ambil semua kamar + jumlah penghuni tiap kamar
        $kamar = Kamar::withCount(['penghuni'])->get();
        // kirimkan ke view
        return view('penghuni.create', compact('roles', 'kamar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kamar' => 'required'
        ]);

        $kamar = Kamar::withCount('penghuni')->findOrFail($request->id_kamar);

        if ($kamar->penghuni_count >= $kamar->capacity) {
            return back()->withErrors([
                'id_kamar' => 'Kamar sudah penuh!'
            ]);
        }

        Penghuni::create($request->all());

        return redirect()->route('penghuni.index')
            ->with('success', 'Penghuni berhasil ditambahkan!');
    }



    public function edit($id_penghuni)
    {
        $penghuni = Penghuni::findOrFail($id_penghuni);
        $roles = Role::all();
        $kamars = Kamar::all();

        return view('penghuni.edit', compact('penghuni', 'roles', 'kamars'));

        $kamarBaru = Kamar::findOrFail($request->id_kamar);
        $penghuni = Penghuni::findOrFail($id_penghuni);

        if ($penghuni->id_kamar != $kamarBaru->id_kamar) {
            $jumlahTerisi = Penghuni::where('id_kamar', $kamarBaru->id_kamar)->count();

            if ($jumlahTerisi >= $kamarBaru->kapasitas) {
                return back()->withErrors(['id_kamar' => 'Kamar sudah penuh!']);
            }
        }

    }

    public function update(Request $request, $id_penghuni)
    {
        $request->validate([
            'nama_lengkap' => 'required|max:100',
            'jenis_kelamin' => 'required',
            'asal_daerah' => 'required|max:100',
            'no_hp' => 'required|max:15',
            'tgl_masuk' => 'required|date',
            'id_role' => 'required|numeric',
            'id_kamar' => 'required|numeric',
        ]);

        $penghuni = Penghuni::findOrFail($id_penghuni);

        // Jika pindah kamar
        if ($penghuni->id_kamar != $request->id_kamar) {

            $kamarBaru = Kamar::findOrFail($request->id_kamar);
            $jumlahTerisi = Penghuni::where('id_kamar', $kamarBaru->id_kamar)->count();

            if ($jumlahTerisi >= $kamarBaru->capacity) {
                return back()->withErrors(['id_kamar' => 'Kamar sudah penuh!']);
            }
        }

        // Update
        $penghuni->update($request->all());

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }


    public function destroy($id_penghuni)
    {
        Penghuni::findOrFail($id_penghuni)->delete();
        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil dihapus.');
    }
}
