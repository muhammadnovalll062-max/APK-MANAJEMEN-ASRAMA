<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penghuni;
use App\Models\Kamar;
use App\Models\Role;

class DashboardController extends Controller
{

    public function __invoke()
    {
        $role = auth()->user()->role->nama_role;

        return match ($role) {
            'admin' => view('dashboard.admin'),
            'ketua asrama' => view('dashboard.ketua'),
            'pengurus' => view('dashboard.pengurus'),
            'penghuni' => view('dashboard.penghuni'),
            default => abort(403),
        };
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalPenghuni = Penghuni::count();

        $kamars = Kamar::withCount('penghuni')->get();

        $totalKamar = $kamars->count();
        $kamarKosong = $kamars->where('penghuni_count', 0)->count();
        $kamarTerisi = $kamars
            ->where('penghuni_count', '>', 0)
            ->where('penghuni_count', '<', 'capacity')
            ->count();
        $kamarPenuh = $kamars
            ->where('penghuni_count', '>=', 'capacity')
            ->count();

        return view('dashboard.index', compact(
            'totalPenghuni',
            'totalKamar',
            'kamarKosong',
            'kamarTerisi',
            'kamarPenuh'
        ));
    }

    // public function index()
    // {
    //     return view('dashboard.index', [
    //         'totalPenghuni' => Penghuni::count(),
    //         'kamarTerisi' => Kamar::whereHas('penghuni')->count(),
    //         'kamarKosong' => Kamar::doesntHave('penghuni')->count(),
    //     ]);
    // }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
