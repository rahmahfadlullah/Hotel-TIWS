@extends('layout')

@section('content')

<style>
    :root {
        --cream: #f5eee6;
        --cream-dark: #e7dfd6;
        --coklat: #8b6f5a;
        --coklat-dark: #5a4635;
        --abu: #b6b6b6;
    }

    .edit-wrapper {
        background: var(--cream);
        padding: 40px 35px;
        border-radius: 25px;
        box-shadow: 0 5px 25px rgba(90, 70, 53, 0.25);
        border: 1px solid rgba(0,0,0,0.08);
        animation: fadeIn 0.5s ease;
    }

    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    label {
        font-weight: 600;
        color: var(--coklat-dark);
    }

    .form-control {
        border-radius: 12px;
        border-color: var(--abu);
    }

    .btn-primary {
        background: var(--coklat);
        border: none;
        font-weight: 700;
        padding: 10px 20px;
        border-radius: 12px;
    }

    .btn-primary:hover {
        background: var(--coklat-dark);
    }

    .btn-outline-primary {
        border-color: var(--coklat);
        color: var(--coklat-dark);
    }

    .btn-outline-primary:hover {
        background: var(--coklat);
        color: white;
    }

    img.rounded {
        border-radius: 14px;
        border: 1px solid #d2c7bf;
        box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    }

    .row-gap {
        row-gap: 20px;
    }
</style>

<div class="edit-wrapper">

    

    <h3 class="mb-4 d-flex align-items-center" style="font-weight:700; color:var(--coklat-dark);">
        <i class="bi bi-door-open me-2"></i> Edit Data Kamar
    </h3>

    <a href="{{ route('kamar.index') }}" class="btn btn-outline-primary mb-3 d-inline-flex align-items-center" style="font-weight: 600; border-radius: 10px;">
        <i class="bi bi-arrow-left-circle me-1"></i> Kembali
    </a>

    <form action="{{ route('kamar.update', $data->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row row-gap">
            <div class="col-md-6">
                <label><i class="bi bi-tag"></i> Room Type</label>
                <select name="id_kategori" class="form-control mb-3">
                    @foreach($kategori as $k)
                    <option value="{{ $k->id }}" {{ $data->id_kategori == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label><i class="bi bi-house"></i> Nama Kamar</label>
                <input type="text" name="nama" value="{{ $data->nama }}" class="form-control mb-3">
            </div>

            <div class="col-md-6">
                <label><i class="bi bi-door-open"></i> Jumlah Kamar</label>
                <input type="number" name="jumlah_kamar" value="{{ $data->jumlah_kamar }}" class="form-control mb-3">
            </div>

            <div class="col-md-6">
                <label><i class="bi bi-aspect-ratio"></i> Ukuran Kamar</label>
                <input type="text" name="ukuran_kamar" value="{{ $data->ukuran_kamar }}" class="form-control mb-3">
            </div>

            <div class="col-md-6">
                <label><i class="bi bi-layout-three-columns"></i> Jumlah Ranjang</label>
                <input type="number" name="jumlah_ranjang" value="{{ $data->jumlah_ranjang }}" class="form-control mb-3">
            </div>

            <div class="col-md-6">
                <label><i class="bi bi-people"></i> Kapasitas</label>
                <input type="number" name="kapasitas_kamar" value="{{ $data->kapasitas_kamar }}" class="form-control mb-3">
            </div>
@csrf
        @method('PUT')

        <div class="row row-gap">
            <div class="col-md-4">
                <label><i class="bi bi-cash-coin"></i> Harga</label>
                <div class="input-group mb-4">
                    <span class="input-group-text" style="background:var(--cream-dark); border:none;">Rp.</span>
                    <input type="text" id="harga" class="form-control" value="{{ number_format($data->harga,0,',','.') }}">
                    <input type="hidden" id="harga_numeric" name="harga" value="{{ $data->harga }} ">
                </div>
            </div>

            <div class="col-md-4">
                <label><i class="bi bi-image"></i> Foto 1</label><br>
                @if($data->foto1)
                    <img src="{{ asset('storage/'.$data->foto1) }}" width="150" class="mb-2 rounded"><br>
                @endif
                <input type="file" name="foto1" class="form-control" accept="image/*">
            </div>

            <div class="col-md-4">
                <label><i class="bi bi-image"></i> Foto 2</label><br>
                @if($data->foto2)
                    <img src="{{ asset('storage/'.$data->foto2) }}" width="150" class="mb-2 rounded"><br>
                @endif
                <input type="file" name="foto2" class="form-control" accept="image/*">
            </div>
        </div>


        <button class="btn btn-primary mt-3">
            <i class="bi bi-save2 me-1"></i> Update
        </button>
    </form>

</div>

<style>
    body {
        padding-top: 20px !important;
    }
</style>

<script>
    const hargaInput = document.getElementById('harga');
    const hargaNumeric = document.getElementById('harga_numeric');

    hargaInput.addEventListener('input', function () {
        let value = this.value.replace(/\D/g, '');
        if (value) {
            this.value = parseInt(value).toLocaleString('id-ID');
        }
        hargaNumeric.value = value;
    });
</script>

@endsection
