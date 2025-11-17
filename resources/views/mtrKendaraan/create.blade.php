@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1>Tambah Kendaraan Baru</h1>

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h4 class="alert-heading">Terjadi Kesalahan!</h4>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('mtrKendaraan.store') }}" method="POST" class="mt-4">
                @csrf

                <div class="mb-3">
                    <label for="model_id" class="form-label">Model</label>
                    <select class="form-select @error('model_id') is-invalid @enderror" id="model_id" name="model_id" required>
                        <option value="">-- Pilih Model --</option>
                        @foreach ($models as $model)
                            <option value="{{ $model->id }}" {{ old('model_id') == $model->id ? 'selected' : '' }}>
                                {{ $model->model }} (Rp {{ number_format($model->harga, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('model_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="warna_id" class="form-label">Warna</label>
                    <select class="form-select @error('warna_id') is-invalid @enderror" id="warna_id" name="warna_id" required>
                        <option value="">-- Pilih Warna --</option>
                        @foreach ($warnas as $warna)
                            <option value="{{ $warna->id }}" {{ old('warna_id') == $warna->id ? 'selected' : '' }}>
                                {{ $warna->warna }}
                            </option>
                        @endforeach
                    </select>
                    @error('warna_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="cc" class="form-label">CC</label>
                    <input type="number" class="form-control @error('cc') is-invalid @enderror" id="cc" name="cc" value="{{ old('cc') }}" min="1" required>
                    @error('cc')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="no_mesin" class="form-label">No Mesin</label>
                    <input type="text" class="form-control @error('no_mesin') is-invalid @enderror" id="no_mesin" name="no_mesin" value="{{ old('no_mesin') }}" required>
                    @error('no_mesin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="no_rangka" class="form-label">No Rangka</label>
                    <input type="text" class="form-control @error('no_rangka') is-invalid @enderror" id="no_rangka" name="no_rangka" value="{{ old('no_rangka') }}" required>
                    @error('no_rangka')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('mtrKendaraan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
