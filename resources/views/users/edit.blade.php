@extends('layouts.sbadmin')

@section('title', 'Edit User')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Edit User</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('users.update', $user->id) }}">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Nama</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ $user->name }}"
               required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email"
               name="email"
               class="form-control"
               value="{{ $user->email }}"
               required>
    </div>

    <div class="form-group">
        <label>Role</label>
        <select name="id_role" class="form-control" required>
            @foreach($roles as $role)
                <option value="{{ $role->id_role }}"
                    {{ $user->id_role == $role->id_role ? 'selected' : '' }}>
                    {{ $role->nama_role }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">
        <i class="fas fa-save"></i> Update
    </button>

    <a href="{{ route('users.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>
@endsection
