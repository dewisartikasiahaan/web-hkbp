@extends('admin.layouts.admin')

@section('title', 'Edit Jadwal Ibadah')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4 fw-bold">Edit Jadwal Ibadah</h2>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">
            <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                           id="tanggal" name="tanggal" value="{{ old('tanggal', $jadwal->tanggal) }}" required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="waktu" class="form-label">Jam</label>
                    <input type="time" class="form-control @error('waktu') is-invalid @enderror" 
                           id="waktu" name="waktu" value="{{ old('waktu', $jadwal->waktu) }}">
                    @error('waktu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tempat" class="form-label">Tempat <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('tempat') is-invalid @enderror" 
                           id="tempat" name="tempat" value="{{ old('tempat', $jadwal->tempat) }}" required>
                    @error('tempat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="pengkhotbah" class="form-label">Pengkhotbah</label>
                    <input type="text" class="form-control @error('pengkhotbah') is-invalid @enderror" 
                           id="pengkhotbah" name="pengkhotbah" value="{{ old('pengkhotbah', $jadwal->pengkhotbah) }}">
                    @error('pengkhotbah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                              id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $jadwal->keterangan) }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection