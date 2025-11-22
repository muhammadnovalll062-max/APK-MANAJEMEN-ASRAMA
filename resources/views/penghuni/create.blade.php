@extends('layouts.app')

@section('content')

<div class="card card-custom p-4">
    <h4>Tambah Penghuni</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('penghuni.store') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control mb-2" required>

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control mb-2">
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <label>Asal Daerah</label>
        <input type="text" name="asal_daerah" class="form-control mb-2" required>

        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control mb-2" required>

        <label>Tanggal Masuk</label>
        <input type="date" name="tgl_masuk" class="form-control mb-2" required>

        <div class="form-group mb-3">
            <label for="id_role">Role</label>
            <select name="id_role" id="id_role" class="form-control" required>
                <option value="" disabled selected>Pilih Role...</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id_role }}">{{ $role->nama_role }}</option>
                @endforeach
            </select>
        </div>


        <div class="form-group mb-3">
           <select name="id_kamar" class="form-control">
            <option value="">-- Pilih Kamar --</option>

            @foreach ($kamar as $k)
                @php
                    $filled = $k->penghuni_count;
                    $capacity = $k->capacity;
                    $isFull = $filled >= $capacity;
                @endphp

                <option value="{{ $k->id_kamar }}"
                    {{ $isFull ? 'disabled' : '' }}>
                    {{ $k->nama_kamar }}
                    ({{ $filled }}/{{ $capacity }})
                    @if($isFull)
                        - Penuh
                    @endif
                </option>
            @endforeach
        </select>
        </div>


        <button class="btn btn-main">Simpan</button>
        <a href="{{ route('penghuni.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.querySelector('select[name="id_kamar"]');
        const warning = document.createElement('div');
        warning.style.color = 'orange';
        warning.style.marginTop = '5px';
        select.parentNode.appendChild(warning);

        select.addEventListener('change', function () {
            const option = select.options[select.selectedIndex];

            if (!option.value) {
                warning.innerHTML = "";
                return;
            }

            const text = option.textContent;
            const match = text.match(/\((\d+)\/(\d+)\)/);

            if (match) {
                const filled = parseInt(match[1]);
                const cap = parseInt(match[2]);

                if (filled > 0 && filled < cap) {
                    warning.innerHTML = "⚠ Kamar ini sudah terisi " + filled + 
                                        " orang (kapasitas " + cap + ").";
                } else {
                    warning.innerHTML = "";
                }
            }
        });
    });
    </script>
</div>

@endsection
