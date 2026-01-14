@extends('layouts.sbadmin')

@section('content')

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Data Penghuni</h6>
        <a href="{{ route('penghuni.create') }}" class="btn btn-sm btn-primary">
            + Tambah Penghuni
        </a>
    </div>

    <div class="card-body">
    @if(session('password_default'))
        <div class="alert alert-warning">
            <strong>AKUN LOGIN PENGHUNI BERHASIL DIBUAT</strong><br>
            Email: <b>{{ session('email_login') }}</b><br>
            Password Default: <b>{{ session('password_default') }}</b><br>
            <small class="text-danger">
                ⚠️ Harap catat! Password ini hanya ditampilkan sekali.
            </small>
        </div>
    @endif

        <!-- WAJIB -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm w-100" id="dataTable">
                <thead class="thead-light">
                    <tr class="text-center">
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Asal Daerah</th>
                        <th>No HP</th>
                        <th>Tanggal Masuk</th>
                        <!-- <th>Role</th> -->
                        <th>Kamar</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <td>{{ $item->nama_lengkap }}</td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td>{{ $item->asal_daerah }}</td>
                            <td>{{ $item->no_hp }}</td>
                            <td class="text-center">
                                {{ $item->tgl_masuk?->format('d-m-Y') ?? '-' }}
                            </td>
                            <!-- <td>{{ $item->role->nama_role ?? '-' }}</td> -->
                            <td>{{ $item->kamar->nama_kamar ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('penghuni.edit', $item->id_penghuni) }}"
                                   class="btn btn-warning btn-sm mb-1">Edit</a>

                                <form action="{{ route('penghuni.destroy', $item->id_penghuni) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus data?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>

@endsection 

@push('scripts')
<script>
    $(document).ready(function () {
        $('#dataTable').DataTable({
            responsive: true,
            autoWidth: false
        });
    });
</script>
@endpush

