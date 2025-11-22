@extends('layouts.app')

@section('content')

<div class="card card-custom p-4">
    <h4>Edit Penghuni</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('penghuni.update', $penghuni->id_penghuni) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" value="{{ $penghuni->nama_lengkap }}" class="form-control mb-2" required>

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control mb-2">
            <option value="Laki-laki" {{ $penghuni->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ $penghuni->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <label>Asal Daerah</label>
        <input type="text" name="asal_daerah" value="{{ $penghuni->asal_daerah }}" class="form-control mb-2">

        <label>No HP</label>
        <input type="text" name="no_hp" value="{{ $penghuni->no_hp }}" class="form-control mb-2">

        <label>Tanggal Masuk</label>
        <input type="date" name="tgl_masuk" value="{{ $penghuni->tgl_masuk }}" class="form-control mb-2">

        <div class="form-group mb-3">
            <label for="id_role">Role</label>
            <select name="id_role" id="id_role" class="form-control" required>
                @foreach ($roles as $role)
                    <option value="{{ $role->id_role }}"
                        {{ $penghuni->id_role == $role->id_role ? 'selected' : '' }}>
                        {{ $role->nama_role }}
                    </option>
                @endforeach
            </select>
        </div>


        <div class="form-group mb-3">
            <label for="id_kamar" class="form-label">Pilih Kamar</label>
            <select name="id_kamar" id="id_kamar" class="form-control" required>
                @foreach ($kamars as $kamar)
                    <option value="{{ $kamar->id_kamar }}"
                        {{ $penghuni->id_kamar == $kamar->id_kamar ? 'selected' : '' }}>
                        {{ $kamar->nama_kamar }}
                    </option>
                @endforeach
            </select>
        </div>


        <button class="btn btn-main">Update</button>
        <a href="{{ route('penghuni.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

@endsection
