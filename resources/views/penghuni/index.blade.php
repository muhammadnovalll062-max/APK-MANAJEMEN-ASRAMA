@extends('layouts.app')

@section('content')

<div class="card card-custom p-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Data Penghuni</h4>
        <a href="{{ route('penghuni.create') }}" class="btn btn-main">+ Tambah Penghuni</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-dark">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Asal Daerah</th>
                <th>No HP</th>
                <th>Tgl Masuk</th>
                <th>Role</th>
                <th>Kamar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $p)
            <tr>
                <td>{{ $p->nama_lengkap }}</td>
                <td>{{ $p->jenis_kelamin }}</td>
                <td>{{ $p->asal_daerah }}</td>
                <td>{{ $p->no_hp }}</td>
                <td>{{ $p->tanggal_masuk }}</td>
                <td><span class="role-badge">{{ $p->role->nama_role }}</span></td>
                <td>{{ $p->kamar->nama_kamar }}</td>
                <td>
                    <!-- Tombol Edit -->
                    <a href="{{ route('penghuni.edit', $p->id_penghuni) }}" 
                    class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('penghuni.destroy', $p->id_penghuni) }}" 
                        method="POST" 
                        style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
