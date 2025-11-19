@extends('layout')

@section('content')

{{-- ICON --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

{{-- STYLE --}}
<style>
    :root{
        --cream: #f7f3ef;
        --cream2: #f0e9e3;
        --cream3: #e8e0d9;
        --coklat: #b08d70;
        --coklat-dark: #8a6a52;
        --coklat-soft: #d2bbaa;
        --border: #c9b6a7;
    }

    /* Background halaman + jarak dari header */
    .page-wrapper{
        margin-top: 65px; /* Jarak dari header */
        padding: 30px;
        overflow: hidden;

        background: linear-gradient(140deg, var(--cream), var(--cream2), var(--cream3));
        border-radius: 20px;
        box-shadow: 0 0 20px rgba(120, 98, 78, 0.25);
        animation: fadeIn 0.6s ease;
    }

    /* TITLE */
    h2 {
        background: var(--coklat-soft);
        padding: 12px 18px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: var(--coklat-dark) !important;
        font-weight: 700;
        box-shadow: 0 0 14px rgba(80, 60, 40, 0.25);
    }

    .title-icon{
        font-size: 26px;
        color: var(--coklat-dark);
    }

    /* FORM BOX DIPERKECIL */
    .form-box{
        background: linear-gradient(160deg, var(--cream), var(--cream2));
        width: 55%;                   /* DIPERKECIL */
        margin: auto;                 /* di tengah */
        padding: 22px;
        border-radius: 18px;
        border: 2px solid var(--border);
        box-shadow: 0 0 16px rgba(100, 80, 60, 0.25);
        animation: fadeIn 0.7s ease;
        color: var(--coklat-dark);
    }

    @keyframes fadeIn{
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* LABEL */
    label{
        margin-top: 10px;
        font-weight: 600;
        color: var(--coklat-dark);
    }

    /* INPUT */
    .form-control{
        background: #f5ebe3;
        border: 1px solid var(--border);
        border-radius: 12px;
        color: var(--coklat-dark);
        transition: 0.25s;
    }

    .form-control:focus{
        background: #fff7ef;
        border-color: var(--coklat);
        box-shadow: 0 0 7px rgba(140, 110, 80, 0.4);
    }

    textarea.form-control{
        height: 110px;
    }

    /* BUTTON UPDATE */
    .btn-update{
        margin-top: 20px;
        background: var(--coklat);
        padding: 10px 24px;
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.25s ease;
        box-shadow: 0 0 12px rgba(80, 60, 40, 0.35);
    }
    .btn-update:hover{
        background: var(--coklat-dark);
        transform: scale(1.05);
    }

    /* BUTTON KEMBALI */
    .btn-back{
        margin-top: 12px;
        background: #d2c3b5;
        padding: 8px 20px;
        border: none;
        border-radius: 12px;
        color: var(--coklat-dark);
        font-weight: 600;
        transition: 0.25s ease;
    }
    .btn-back:hover{
        background: #b6a292;
        transform: scale(1.05);
    }

</style>

<div class="page-wrapper">

{{-- TITLE --}}
<h5>
    <i class="bi bi-pencil-square title-icon"></i> Edit Kategori
</h5>

{{-- FORM --}}
<div class="form-box">

<form action="{{ route('kategori.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label><i class="bi bi-tag"></i> Room Type</label>
    <input type="text" name="nama" value="{{ $data->nama }}" class="form-control">

    <label><i class="bi bi-card-text"></i> Deskripsi</label>
    <textarea name="deskripsi" class="form-control">{{ $data->deskripsi }}</textarea>

    <button class="btn-update">
        <i class="bi bi-arrow-repeat"></i> Update
    </button>

    <a href="{{ route('kategori.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

</form>

</div>
</div>

@endsection
