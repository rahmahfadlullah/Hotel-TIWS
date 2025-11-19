@extends('layout')

@section('content')
<div class="page-background p-4">

    {{-- Judul --}}
  <h2 class="text-center mb-4" style="color:#5a4635; font-weight:700; padding-top:40px;">

        <i class="bi bi-door-open-fill me-2"></i> Data Kamar
    </h2>

    {{-- Tombol Tambah --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('kamar.create') }}" class="btn btn-add">
            <i class="bi bi-plus-circle"></i> Tambah Kamar
        </a>
    </div>

    {{-- Tabel --}}
    <div class="table-responsive">
        <table class="table align-middle custom-table">
            <thead>
                <tr>
                    <th><i class="bi bi-hash"></i> ID</th>
                    <th><i class="bi bi-image"></i> Foto</th>
                    <th><i class="bi bi-tag-fill"></i> Room Type</th>
                    <th><i class="bi bi-door-closed-fill"></i> Nama Kamar</th>
                    <th><i class="bi bi-cash-stack"></i> Harga</th>
                    <th><i class="bi bi-gear"></i> Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data as $row)
                <tr class="hover-row">
                    <td>{{ $row->id }}</td>

                    {{-- FOTO 1 --}}
                    <td>
                        @if ($row->foto1 && file_exists(storage_path('app/public/'.$row->foto1)))
                            <img src="{{ asset('storage/' . $row->foto1) }}" width="70"
                                 class="rounded shadow-sm border">
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </td>

                    <td>{{ $row->kategori->nama }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>Rp. {{ number_format($row->harga,0,',','.') }}</td>

                    {{-- Aksi --}}
                    <td>
                        {{-- DETAIL --}}
                        <a href="{{ route('kamar.show', $row->id) }}" class="btn btn-detail btn-sm mb-1">
                            <i class="bi bi-eye-fill"></i> Detail
                        </a>

                        {{-- EDIT --}}
                        <a href="{{ route('kamar.edit', $row->id) }}" class="btn btn-edit btn-sm mb-1">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        {{-- DELETE --}}
                        <form action="{{ route('kamar.destroy', $row->id) }}" 
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete btn-sm mb-1">
                                <i class="bi bi-trash-fill"></i> Hapus
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

{{-- STYLE TEMA --}}
<style>

    /* Background Halaman */
.page-background {
    background: linear-gradient(160deg, #f7f3ef, #f3ede7, #e9e4df);
    border-radius: 22px; /* tetap ada lengkungan */
    box-shadow: 0 0 20px rgba(120, 98, 78, 0.25);
    animation: fadeInPage 0.6s ease;

    /* spasi agar tidak menempel ke header */
    margin-top: 65px; /* beri jarak ke header "TIWS Hotel Admin" */
    padding: 30px;
    overflow: hidden;
}


    @keyframes fadeInPage {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Tabel */
    .custom-table {
        width: 100%;
        border-radius: 14px;
        overflow: hidden;
        background: linear-gradient(160deg, #f0e9e2, #e5dcd3, #d8cec4);
        color: #4b3b2f;
        box-shadow: 0 4px 12px rgba(102, 82, 65, 0.25);
    }

    thead {
        background: linear-gradient(90deg, #c1b2a3, #d1c4b8);
        color: #3c2f25;
        font-weight: 600;
        letter-spacing: 0.6px;
    }

    tbody td {
        font-size: 14px;
        padding: 12px;
    }

    /* Row Hover */
    .hover-row {
        transition: 0.25s ease;
    }
    .hover-row:hover {
        background: linear-gradient(90deg, #f3eee9, #eae4dd);
        transform: translateX(4px);
        box-shadow: 0 2px 10px rgba(120, 98, 78, 0.2);
    }

    /* Tombol Tambah */
    .btn-add {
        background: linear-gradient(45deg, #b29982, #c7b39e);
        color: #3d2e22;
        font-weight: 600;
        border-radius: 12px;
        padding: 8px 14px;
        transition: 0.25s;
        border: none;
    }
    .btn-add:hover {
        transform: scale(1.05);
        box-shadow: 0 0 10px rgba(78, 63, 49, 0.5);
    }

    /* BTN DETAIL */
    .btn-detail {
        background: #e7dfd6;
        border: none;
        color: #3b2d22;
        font-weight: 600;
        border-radius: 10px;
        transition: 0.25s;
    }
    .btn-detail:hover {
        background: #d3c5b8;
        transform: scale(1.05);
    }

    /* Tombol Edit */
    .btn-edit {
        background: #ccb8a4;
        border: none;
        color: #3d2e22;
        font-weight: 600;
        border-radius: 10px;
        transition: 0.25s;
    }
    .btn-edit:hover {
        background: #b89f88;
        transform: scale(1.05);
    }

    /* Tombol Delete */
    .btn-delete {
        background: #a78b71;
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 10px;
        transition: 0.25s;
    }
    .btn-delete:hover {
        background: #8d725b;
        transform: scale(1.05);
    }

</style>

{{-- ICON --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

@endsection
