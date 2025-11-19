@extends('layout')

@section('content')

<div class="page-background p-4">

    {{-- Judul --}}
    <h2 class="text-center mb-4 page-title">
        <i class="bi bi-grid-3x3-gap-fill me-2"></i> Data Kategori Kamar
    </h2>

    {{-- Tombol Tambah --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('kategori.create') }}" class="btn btn-add">
            <i class="bi bi-plus-circle"></i> Tambah Kategori
        </a>
    </div>

    {{-- Tabel --}}
    <div class="table-responsive">
        <table class="table align-middle custom-table">
            <thead>
                <tr>
                    <th><i class="bi bi-hash"></i> ID</th>
                    <th><i class="bi bi-tag-fill"></i> Room Type</th>
                    <th><i class="bi bi-card-text"></i> Deskripsi</th>
                    <th><i class="bi bi-gear"></i> Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $row)
                <tr class="hover-row">
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->deskripsi }}</td>
                    <td>
                        <a href="{{ route('kategori.edit', $row->id) }}" class="btn btn-edit btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        <form action="{{ route('kategori.destroy', $row->id) }}" 
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete btn-sm">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

{{-- STYLE --}}
<style>

    :root {
        --cream: #f5eee6;
        --cream-dark: #e7dfd6;
        --coklat: #8b6f5a;
        --coklat-dark: #5a4635;
        --abu: #b6b6b6;
    }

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

    /* JUDUL */
    .page-title {
        color: var(--coklat-dark);
        font-weight: 700;
    }

    /* Tabel */
    .custom-table {
        width: 100%;
        border-radius: 14px;
        overflow: hidden;
        background: var(--cream);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        color: var(--coklat-dark);
    }

    thead {
        background: var(--coklat);
        color: white;
        font-weight: 600;
        letter-spacing: 0.4px;
    }

    tbody td {
        font-size: 14px;
        padding: 12px;
    }

    .hover-row {
        transition: 0.25s ease;
    }

    .hover-row:hover {
        background: #f1ebe5;
        transform: translateX(4px);
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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

    /* Tombol Edit */
    .btn-edit {
        background: #c9b8a7;
        border: none;
        color: var(--coklat-dark);
        font-weight: 600;
        border-radius: 10px;
        transition: 0.25s;
    }
    .btn-edit:hover {
        background: #b49e8b;
        transform: scale(1.05);
    }

    /* Tombol Delete */
    .btn-delete {
        background: #b37b5b;
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 10px;
        transition: 0.25s;
    }
    .btn-delete:hover {
        background: #8c5c42;
        transform: scale(1.05);
    }

</style>

{{-- ICON --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

@endsection
