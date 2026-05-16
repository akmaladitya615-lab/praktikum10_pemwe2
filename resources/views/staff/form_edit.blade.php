@extends('layout.app')

@section('content')

<h4 class="mb-3">Form Edit Staff</h4>

<form method="POST"
      action="{{ route('staff.update', $row->id) }}"
      enctype="multipart/form-data"
      class="row g-3">

    @csrf
    @method('PUT')

    <div class="col-md-6">
        <label class="form-label">NIP</label>
        <input type="text"
               name="nip"
               class="form-control"
               value="{{ old('nip', $row->nip) }}"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Nama Staff</label>
        <input type="text"
               name="nama"
               class="form-control"
               value="{{ old('nama', $row->nama) }}"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label d-block">Jenis Kelamin</label>
        @foreach($ar_gender as $g)
            <div class="form-check form-check-inline">
                <input class="form-check-input"
                       type="radio"
                       name="gender"
                       value="{{ $g }}"
                       {{ old('gender', $row->gender) == $g ? 'checked' : '' }}>
                <label class="form-check-label">{{ $g }}</label>
            </div>
        @endforeach
    </div>

    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email"
               name="email"
               class="form-control"
               value="{{ old('email', $row->email) }}"
               required>
    </div>

    <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea name="alamat"
                  class="form-control"
                  rows="3"
                  required>{{ old('alamat', $row->alamat) }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label">Ganti Foto (Kosongkan jika tidak diubah)</label>
        <input type="file" name="foto" class="form-control">

        @if($row->foto)
            <div class="mt-2">
                <img src="{{ asset('storage/'.$row->foto) }}"
                     width="100"
                     class="img-thumbnail">
            </div>
        @endif
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('staff.index') }}"
           class="btn btn-secondary">
           Kembali
        </a>
    </div>

</form>

@endsection