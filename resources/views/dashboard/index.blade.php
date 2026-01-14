@extends('layouts.sbadmin')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Dashboard Manajemen Asrama</h1>

    <div class="row">

        <!-- Total Penghuni -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Penghuni
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ $totalPenghuni }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Kamar -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                        Total Kamar
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ $totalKamar }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Kamar Terisi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Kamar Terisi
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ $kamarTerisi }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Kamar Penuh -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                        Kamar Penuh
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ $kamarPenuh }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
