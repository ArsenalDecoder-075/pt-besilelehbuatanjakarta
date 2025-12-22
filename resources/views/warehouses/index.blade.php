@extends('layouts.admin')
@section('title', 'Daftar Gudang')
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Manajemen Gudang</h3>
        <div class="card-tools">
            <a href="{{ route('warehouses.create') }}" class="btn btn-primary btn-sm">Tambah Gudang</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Gudang</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($warehouses as $w)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $w->warehouse_code }}</td>
                    <td>{{ $w->warehouse_name }}</td>
                    <td>{{ $w->location }}</td>
                    <td>
                        <a href="{{ route('warehouses.edit', $w->warehouse_id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('warehouses.destroy', $w->warehouse_id) }}" method="POST" class="d-inline">
                             @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection