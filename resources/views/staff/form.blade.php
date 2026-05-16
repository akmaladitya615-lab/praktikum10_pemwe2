@extends('layout.app')
@section('content')

<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="card-title mb-3">Form Tambah Staff</h5>

        {{-- ALERT ERROR --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="row g-3"
              method="POST"
              action="{{ route('staff.store') }}"
              enctype="multipart/form-data">
            @csrf

            {{-- NIP --}}
            <div class="col-md-12">
                <label class="form-label">NIP</label>
                <input type="text"
                       class="form-control @error('nip') is-invalid @enderror"
                       name="nip"
                       value="{{ old('nip') }}"
                       placeholder="Contoh: 101"
                       required>

                @error('nip')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- NAMA --}}
            <div class="col-md-12">
                <label class="form-label">Nama</label>
                <input type="text"
                       class="form-control @error('nama') is-invalid @enderror"
                       name="nama"
                       value="{{ old('nama') }}"
                       placeholder="Nama Staff"
                       required>

                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- GENDER --}}
            <div class="col-md-12">
                <label class="form-label d-block">Jenis Kelamin</label>

                @foreach($ar_gender as $g)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input"
                               type="radio"
                               name="gender"
                               value="{{ $g }}"
                               {{ old('gender') == $g ? 'checked' : '' }}>

                        <label class="form-check-label">{{ $g }}</label>
                    </div>
                @endforeach

                @error('gender')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            {{-- ALAMAT --}}
            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea class="form-control @error('alamat') is-invalid @enderror"
                          name="alamat"
                          rows="3"
                          required>{{ old('alamat') }}</textarea>

                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div class="col-md-12">
                <label class="form-label">Email</label>
                <input type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="email@contoh.com"
                       required>

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- FOTO --}}
            <div class="col-md-12">
                <label class="form-label">Foto Staff</label>
                <input type="file"
                       class="form-control @error('foto') is-invalid @enderror"
                       name="foto">

                @error('foto')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>

                <a href="{{ route('staff.index') }}"
                   class="btn btn-secondary">
                   Batal
                </a>
            </div>

        </form>
    </div>
</div>

@endsection