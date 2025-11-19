@extends('layout')

@section('content')

{{-- ==== ICON ==== --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

{{-- ==== STYLE ==== --}}
<style>
    /* Background halaman */
    body {
        background: linear-gradient(135deg, #f2e9dc, #e9dfd2, #dcd3c9); /* cream abu */
        background-size: cover;
        padding: 20px;
    }

    /* Container Form */
    .form-box {
        background: linear-gradient(160deg, #f1e5d6, #e8dac7, #d7c8b8); /* cream coklat muda */
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 0 15px rgba(150, 130, 100, 0.2);
        animation: fadeIn 0.6s ease;
        color: #4a3b2c; /* coklat tua */
        border: 2px solid #cbbba5;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0);   }
    }

    h2 {
        background: linear-gradient(90deg, #e8dccb, #f3e9dd); /* soft cream */
        padding: 10px 16px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 0 10px rgba(160, 150, 130, 0.3);
        color: #5b4a3b !important; /* coklat elegan */
        font-size: 1.2rem;
    }

    label {
        margin-top: 12px;
        font-weight: 600;
        color: #6a5847; /* coklat medium */
    }

    .form-control {
        background: #f0e6d8; /* cream */
        border: 1px solid #c5b6a5; 
        color: #4a3b2c;
        border-radius: 10px;
        transition: 0.3s ease;
    }

    .form-control:focus {
        background: #f7f1e7;
        border-color: #9c8b78;
        box-shadow: 0 0 6px rgba(120, 110, 95, 0.6);
    }

    textarea.form-control {
        height: 120px;
    }

    /* BUTTON */
    .btn-save {
        margin-top: 20px;
        background: linear-gradient(45deg, #b39a7c, #cbb79f); /* coklat soft */
        border: none;
        padding: 10px 25px;
        color: #fff;
        font-weight: bold;
        border-radius: 12px;
        transition: 0.25s;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 0 8px rgba(120, 100, 80, 0.3);
    }

    .btn-save:hover {
        transform: scale(1.04);
        box-shadow: 0 0 12px rgba(120, 100, 80, 0.5);
    }
</style>


<div class="form-box">

<h2>
    <i class="bi bi-clipboard-plus title-icon"></i> Tambah Kategori
</h2>

<form action="{{ route('kategori.store') }}" method="POST">
    @csrf

    <label><i class="bi bi-tag"></i> Room Type</label>
    <input type="text" name="nama" class="form-control">

    <label><i class="bi bi-card-text"></i> Deskripsi</label>
    <textarea name="deskripsi" class="form-control"></textarea>

    <button class="btn-save">
        <i class="bi bi-check2-circle"></i> Simpan
    </button>

</form>

</div>

@endsection
