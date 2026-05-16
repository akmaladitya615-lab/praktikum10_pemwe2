@extends('layout.app')

@section('content')

<h4 class="mb-3">Data Staff</h4>

<div class="mb-3">
    <a href="{{ route('staff.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Staff
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark text-center">
        <tr>
            <th>No</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Gender</th>
            <th>Email</th>
            <th>Foto</th>
            <th width="200">Aksi</th>
        </tr>
    </thead>

    <tbody>
    @foreach ($ar_staff as $row)
    <tr>
        <td class="text-center">{{ $loop->iteration }}</td>
        <td>{{ $row->nip }}</td>
        <td>{{ $row->nama }}</td>
        <td class="text-center">{{ $row->gender }}</td>
        <td>{{ $row->email }}</td>

        <td class="text-center">
            @php
                if ($row->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($row->foto)) {
                    $tampilFoto = asset('storage/' . $row->foto);
                } else {
                    $tampilFoto = asset('storage/staff/profile.jpg');
                }
            @endphp

            <img src="{{ $tampilFoto }}"
                 width="70"
                 height="70"
                 class="img-thumbnail"
                 style="object-fit: cover;">
        </td>

        <td class="text-center">
            <form action="{{ route('staff.destroy', $row->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin hapus {{ $row->nama }}?');">

                @csrf
                @method('DELETE')

                <a href="{{ route('staff.show', $row->id) }}"
                   class="btn btn-info btn-sm">
                    <i class="bi bi-eye"></i>
                </a>

                <a href="{{ route('staff.edit', $row->id) }}"
                   class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-fill"></i>
                </a>

                <button type="submit"
                        class="btn btn-danger btn-sm">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </td>

    </tr>
    @endforeach
    </tbody>
</table>

@endsection