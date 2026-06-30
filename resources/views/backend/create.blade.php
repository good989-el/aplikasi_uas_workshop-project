@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white"><strong>Tambah Data Workshop IT</strong></div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('workshop.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Tema Workshop</label>
                        <input type="text" name="tema" class="form-control" value="{{ old('tema') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pembicara</label>
                        <input type="text" name="pembicara" class="form-control" value="{{ old('pembicara') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi') }}" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penyelenggara</label>
                            <input type="text" name="penyelenggara" class="form-control" value="{{ old('penyelenggara') }}" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Gambar Banner Workshop</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('workshop.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                        <button type="submit" class="btn btn-success btn-sm">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection