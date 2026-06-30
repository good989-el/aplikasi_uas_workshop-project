@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-warning text-dark"><strong>Edit Data Workshop IT</strong></div>
            <div class="card-body">
                <form action="{{ route('workshop.update', $workshop->id_workshop) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Tema Workshop</label>
                        <input type="text" name="tema" class="form-control" value="{{ old('tema', $workshop->tema) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pembicara</label>
                        <input type="text" name="pembicara" class="form-control" value="{{ old('pembicara', $workshop->pembicara) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $workshop->lokasi) }}" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $workshop->tanggal) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penyelenggara</label>
                            <input type="text" name="penyelenggara" class="form-control" value="{{ old('penyelenggara', $workshop->penyelenggara) }}" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Gambar Saat Ini</label><br>
                        @if($workshop->gambar)
                            <img src="{{ asset('storage/' . $workshop->gambar) }}" class="rounded mb-2" style="width: 150px;"><br>
                        @endif
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <span class="text-muted small">*Biarkan kosong jika tidak ingin mengubah gambar.</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('workshop.index') }}" class="btn btn-secondary btn-sm">Batal</a>
                        <button type="submit" class="btn btn-primary btn-sm">Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection