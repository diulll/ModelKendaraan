@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Detail Kendaraan</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Model:</div>
                        <div class="col-md-8">{{ $mtrKendaraan->model->model }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Harga Model:</div>
                        <div class="col-md-8">Rp {{ number_format($mtrKendaraan->model->harga, 0, ',', '.') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Warna:</div>
                        <div class="col-md-8">
                            <span class="badge bg-secondary">{{ $mtrKendaraan->warna->warna }}</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">CC:</div>
                        <div class="col-md-8">{{ $mtrKendaraan->cc }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">No Mesin:</div>
                        <div class="col-md-8">{{ $mtrKendaraan->no_mesin }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">No Rangka:</div>
                        <div class="col-md-8">{{ $mtrKendaraan->no_rangka }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 fw-bold">Dibuat:</div>
                        <div class="col-md-8">{{ $mtrKendaraan->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('mtrKendaraan.edit', $mtrKendaraan->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('mtrKendaraan.index') }}" class="btn btn-secondary">Kembali</a>
                <form action="{{ route('mtrKendaraan.destroy', $mtrKendaraan->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
