@extends('layouts.sbadmin')

@section('title', 'Tambah User')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Tambah User</h1>

<form method="POST" action="{{ route('users.store') }}">
    @csrf

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Role</label>
        <select name="id_role" class="form-control" required>
            <option value="">-- Pilih Role --</option>
            @foreach($roles as $role)
                <option value="{{ $role->id_role }}">
                    {{ $role->nama_role }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">
        <i class="fas fa-save"></i> Simpan
    </button>

    <a href="{{ route('users.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>
@endsection
