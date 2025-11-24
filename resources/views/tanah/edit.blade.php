@extends('layouts.app')

@section('title', 'Edit Data Bangunan')

@section('content')
<div class="card m-4 shadow-sm">
    <div class="card-header bg-warning text-white">
        <h2 class="card-title text-center">Edit Data Bangunan</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('bangunan.update', $bangunan->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_bangunan" class="form-label">Nama Bangunan</label>
                <input type="text" name="nama_bangunan" id="nama_bangunan"
                       value="{{ old('nama_bangunan', $bangunan->nama_bangunan) }}"
                       class="form-control @error('nama_bangunan') is-invalid @enderror">
                @error('nama_bangunan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="kode_bangunan" class="form-label">Kode Bangunan</label>
                <input type="text" name="kode_bangunan" id="kode_bangunan"
                       value="{{ old('kode_bangunan', $bangunan->kode_bangunan) }}"
                       class="form-control @error('kode_bangunan') is-invalid @enderror">
                @error('kode_bangunan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tanah_id" class="form-label">Tanah</label>
                <select name="tanah_id" id="tanah_id"
                        class="form-control @error('tanah_id') is-invalid @enderror">
                    <option value="">-- Pilih Tanah --</option>
                    @foreach($tanahList as $tanah)
                        <option value="{{ $tanah->id }}"
                            {{ $bangunan->tanah_id == $tanah->id ? 'selected' : '' }}>
                            {{ $tanah->nama_tanah }}
                        </option>
                    @endforeach
                </select>
                @error('tanah_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-warning me-2">Update</button>
                <a href="{{ route('bangunan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
