@extends('layouts.admin')
@section('title', 'Tambah Gudang')
@section('content')
<div class="card">
    <form action="{{ route('warehouses.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label>Kode Gudang</label>
                <input type="text" name="warehouse_code" class="form-control @error('warehouse_code') is-invalid @enderror" value="{{ old('warehouse_code') }}">
                @error('warehouse_code') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Nama Gudang</label>
                <input type="text" name="warehouse_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="location" class="form-control">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('warehouses.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection