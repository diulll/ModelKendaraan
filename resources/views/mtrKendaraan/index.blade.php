@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Data Kendaraan</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('mtrKendaraan.create') }}" class="btn btn-primary">Tambah Kendaraan</a>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Model</th>
                    <th>Warna</th>
                    <th>CC</th>
                    <th>No Mesin</th>
                    <th>No Rangka</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kendaraans as $kendaraan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kendaraan->model->model }}</td>
                        <td>{{ $kendaraan->warna->warna }}</td>
                        <td>{{ $kendaraan->cc }}</td>
                        <td>{{ $kendaraan->no_mesin }}</td>
                        <td>{{ $kendaraan->no_rangka }}</td>
                        <td>
                            <a href="{{ route('mtrKendaraan.show', $kendaraan->id) }}" class="btn btn-sm btn-info">Lihat</a>
                            <a href="{{ route('mtrKendaraan.edit', $kendaraan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('mtrKendaraan.destroy', $kendaraan->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data kendaraan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">
        {{ $kendaraans->links() }}
    </div>
</div>
@endsection
