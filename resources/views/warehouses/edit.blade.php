@extends('layouts.admin')
@section('title', 'Edit Gudang')
@section('content')
<div class="card">
    <form action="{{ route('warehouses.update', $warehouse->warehouse_id) }}" method="POST">
        @csrf @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label>Kode Gudang</label>
                <input type="text" name="warehouse_code" class="form-control" value="{{ $warehouse->warehouse_code }}">
            </div>
            <div class="form-group">
                <label>Nama Gudang</label>
                <input type="text" name="warehouse_name" class="form-control" value="{{ $warehouse->warehouse_name }}">
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="location" class="form-control" value="{{ $warehouse->location }}">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('warehouses.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection