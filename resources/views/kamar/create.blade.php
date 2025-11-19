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

    .create-wrapper {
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

    .row-gap {
        row-gap: 20px;
    }

</style>

<div class="create-wrapper">

    <a href="{{ route('kamar.index') }}" class="btn btn-outline-primary mb-3 d-inline-flex align-items-center" style="font-weight: 600; border-radius: 10px;">
        <i class="bi bi-arrow-left-circle me-1"></i> Kembali
    </a>

    <h2 class="mb-4 d-flex align-items-center" style="font-weight:700; color:var(--coklat-dark);">
        <i class="bi bi-door-open me-2"></i> Tambah Data Kamar
    </h2>

    <form action="{{ route('kamar.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row row-gap">

            <div class="col-md-6">
                <label><i class="bi bi-tag"></i> Room Type</label>
                <select name="id_kategori" class="form-control mb-3" required>
                    <option value="" disabled selected>-- Pilih Room Type --</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label><i class="bi bi-house"></i> Nama Kamar</label>
                <input type="text" name="nama" class="form-control mb-3" required>
            </div>

            <div class="col-md-6">
                <label><i class="bi bi-door-open"></i> Jumlah Kamar</label>
                <input type="number" name="jumlah_kamar" class="form-control mb-3" required min="1">
            </div>

            <div class="col-md-6">
                <label><i class="bi bi-aspect-ratio"></i> Ukuran Kamar</label>
                <input type="text" name="ukuran_kamar" class="form-control mb-3" required>
            </div>

            <div class="col-md-6">
                <label><i class="bi bi-layout-three-columns"></i> Jumlah Ranjang</label>
                <select name="jumlah_ranjang" class="form-control mb-3" required>
                    <option value="" disabled selected>-- Pilih Jumlah Ranjang --</option>
                    <option value="1">1 Ranjang</option>
                    <option value="2">2 Ranjang</option>
                </select>
            </div>

            <div class="col-md-6">
                <label><i class="bi bi-people"></i> Kapasitas</label>
                <input type="number" name="kapasitas_kamar" class="form-control mb-3" required min="1">
            </div>

            <div class="col-md-6">
                <label><i class="bi bi-cash-coin"></i> Harga</label>
                <div class="input-group mb-4">
                    <span class="input-group-text" style="background:var(--cream-dark); border:none;">Rp.</span>
                    <input type="text" id="harga" class="form-control" placeholder="500.000" required>
                    <input type="hidden" id="harga_numeric" name="harga">
                </div>
            </div>

        </div>

        <div class="row mt-3">
            <div class="col-md-6 mb-4">
                <label><i class="bi bi-image"></i> Foto 1</label>
                <input type="file" name="foto1" class="form-control" accept="image/*">
            </div>

            <div class="col-md-6 mb-4">
                <label><i class="bi bi-image"></i> Foto 2</label>
                <input type="file" name="foto2" class="form-control" accept="image/*">
            </div>
        </div>

        <button class="btn btn-primary mt-3">
            <i class="bi bi-check2-circle me-1"></i> Simpan
        </button>

    </form>

</div>

<script>
const hargaInput = document.getElementById('harga');
const hargaNumeric = document.getElementById('harga_numeric');

hargaInput.addEventListener('input', function () {
    let value = parseInt(this.value.replace(/\D/g, '')) || 0;
    this.value = value.toLocaleString('id-ID');
    hargaNumeric.value = value;
});
</script>

@endsection
