@extends('layouts.app')

@section('title', 'Edit Data Ruangan')

@section('content')
<div class="card m-4 shadow-sm">
    <div class="card-header bg-warning text-white">
        <h2 class="card-title text-center">Edit Data Ruangan</h2>
    </div>

    <div class="card-body">
        <form action="{{ route('ruangan.update', $ruangan->id) }}" method="post">
            @csrf
            @method('PUT')

            {{-- Nama Ruangan --}}
            <div class="mb-3">
                <label for="inputNamaRuangan" class="form-label">Nama Ruangan</label>
                <input type="text" name="nama_ruangan" id="inputNamaRuangan"
                       value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}"
                       class="form-control @error('nama_ruangan') is-invalid @enderror">

                @error('nama_ruangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Kode Ruangan --}}
            <div class="mb-3">
                <label for="inputKodeRuangan" class="form-label">Kode Ruangan</label>
                <input type="text" name="kode_ruangan" id="inputKodeRuangan"
                       value="{{ old('kode_ruangan', $ruangan->kode_ruangan) }}"
                       class="form-control @error('kode_ruangan') is-invalid @enderror">

                @error('kode_ruangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Bangunan --}}
            <div class="mb-3">
                <label for="inputBangunan" class="form-label">Bangunan</label>
                <select name="bangunan_id" id="inputBangunan"
                        class="form-control @error('bangunan_id') is-invalid @enderror">
                    <option value="">-- Pilih Bangunan --</option>

                    @foreach($bangunan as $b)
                        <option value="{{ $b->id }}"
                            {{ old('bangunan_id', $ruangan->bangunan_id) == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_bangunan }}
                        </option>
                    @endforeach
                </select>

                @error('bangunan_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-warning me-2">Update</button>
                <a href="{{ route('ruangan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>

        </form>
    </div>

</div>
@endsection
