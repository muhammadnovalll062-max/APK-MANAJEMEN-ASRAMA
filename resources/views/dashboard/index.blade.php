@extends('layouts.app')

@section('content')
<h1 class="neon" style="font-size: 32px; margin-bottom: 20px;">Dashboard Asrama</h1>

<div style="display: flex; gap: 20px;">

    <!-- Card 1 -->
    <div class="glass neon-border" style="width: 260px; padding: 20px;">
        <h3 class="neon">Total Penghuni</h3>
        <p style="font-size: 28px; margin-top: 10px;">{{ $totalPenghuni ?? 0 }}</p>
    </div>

    <!-- Card 2 -->
    <div class="glass neon-border" style="width: 260px; padding: 20px;">
        <h3 class="neon">Kamar Terisi</h3>
        <p style="font-size: 28px; margin-top: 10px;">{{ $kamarTerisi ?? 0 }}</p>
    </div>

    <!-- Card 3 -->
    <div class="glass neon-border" style="width: 260px; padding: 20px;">
        <h3 class="neon">Kamar Kosong</h3>
        <p style="font-size: 28px; margin-top: 10px;">{{ $kamarKosong ?? 0 }}</p>
    </div>

</div>
@endsection
