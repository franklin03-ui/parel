@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card" style="max-width: 600px; width: 100%;">
        <div class="card-header text-center">
            Edit Data Ruangan
        </div>

        <div class="card-body">
            <form action="{{ route('ruangan.update', $ruangan->id) }}" method="post">
                @csrf
                @method('PUT')

                {{-- Nama Ruangan --}}
                <div class="mb-3">
                    <label for="nama_ruangan" class="form-label">Nama Ruangan</label>
                    <input type="text" 
                        name="nama_ruangan" 
                        id="nama_ruangan"
                        value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}"
                        class="form-control @error('nama_ruangan') is-invalid @enderror">

                    @error('nama_ruangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kode Ruangan --}}
                <div class="mb-3">
                    <label for="kode_ruangan" class="form-label">Kode Ruangan</label>
                    <input type="text" 
                        name="kode_ruangan" 
                        id="kode_ruangan"
                        value="{{ old('kode_ruangan', $ruangan->kode_ruangan) }}"
                        class="form-control @error('kode_ruangan') is-invalid @enderror">

                    @error('kode_ruangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol Aksi --}}
                <div class="text-end">
                    <button class="btn btn-success me-2" type="submit">SIMPAN</button>
                    <button type="button" class="btn btn-danger"
                        onclick="window.location='{{ route('ruangan.index') }}'">BATAL</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
