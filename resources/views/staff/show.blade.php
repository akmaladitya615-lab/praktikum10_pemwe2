@extends('layout.app')
@section('content')

<div class="d-flex justify-content-center">
    <div class="card shadow-sm" style="max-width: 600px; width:100%;">
        <div class="row g-0">

            {{-- FOTO --}}
            <div class="col-md-4 d-flex align-items-center justify-content-center p-3">
                @php
                    if ($row->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($row->foto)) {
                        $tampilFoto = asset('storage/' . $row->foto);
                    } else {
                        $tampilFoto = asset('storage/staff/profile.jpg');
                    }
                @endphp

                <img src="{{ $tampilFoto }}"
                     class="img-fluid rounded img-thumbnail"
                     style="object-fit: cover; height:200px;"
                     alt="Foto Staff">
            </div>

            {{-- DETAIL --}}
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title fw-bold border-bottom pb-2 mb-3">
                        Detail Staff
                    </h5>

                    <p><strong>Nama:</strong> {{ $row->nama }}</p>
                    <p><strong>NIP:</strong> {{ $row->nip }}</p>
                    <p><strong>Jenis Kelamin:</strong> {{ $row->gender }}</p>
                    <p><strong>Email:</strong> {{ $row->email }}</p>
                    <p><strong>Alamat:</strong> {{ $row->alamat }}</p>

                    <hr/>

                    <a href="{{ route('staff.index') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection