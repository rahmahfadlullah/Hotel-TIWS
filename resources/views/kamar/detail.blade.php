@extends('layout')

@section('content')

<div class="page-fix-top"></div>

<div class="page-background p-4">

    <div class="d-flex justify-content-center">
        <div class="detail-card p-4">

            <h3 class="text-center mb-4 room-title">
                <i class="bi bi-door-open-fill"></i> {{ $kamar->nama }}
            </h3>

            {{-- FOTO SLIDER --}}
            <div class="slider-container mb-4">
                <button class="slider-btn left" onclick="prevSlide()">&#10094;</button>

                <div class="slider-wrapper">
                    <div class="slider-track">
                        
                        @if ($kamar->foto1)
                            <img src="{{ asset('storage/' . $kamar->foto1) }}" class="slide-img">
                        @endif

                        @if ($kamar->foto2)
                            <img src="{{ asset('storage/' . $kamar->foto2) }}" class="slide-img">
                        @endif

                    </div>
                </div>

                <button class="slider-btn right" onclick="nextSlide()">&#10095;</button>
            </div>

            <table class="table table-borderless detail-table">
                <tr><th><i class="bi bi-ui-checks"></i> Room Type</th><td>{{ $kamar->kategori->nama }}</td></tr>
                <tr><th><i class="bi bi-123"></i> Jumlah Kamar</th><td>{{ $kamar->jumlah_kamar }}</td></tr>
                <tr><th><i class="bi bi-bounding-box"></i> Ukuran Kamar</th><td>{{ $kamar->ukuran_kamar }}</td></tr>
                <tr><th><i class="bi bi-layout-wtf"></i> Jumlah Ranjang</th><td>{{ $kamar->jumlah_ranjang }}</td></tr>
                <tr><th><i class="bi bi-people-fill"></i> Kapasitas</th><td>{{ $kamar->kapasitas_kamar }} Orang</td></tr>
                <tr><th><i class="bi bi-cash-coin"></i> Harga</th>
                    <td>Rp. {{ number_format($kamar->harga,0,',','.') }}</td></tr>
            </table>

            <div class="text-center mt-3">
                <a href="{{ route('kamar.index') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

        </div>
    </div>

</div>

<style>

    /* HEADER FIX */
    .page-fix-top {
        height: 40px;
        width: 100%;
    }

    /* BACKGROUND */
    .page-background {
        background: linear-gradient(140deg, #f4f1ec, #eee8df, #e6ded3);
        border-radius: 18px;
    }

    /* CARD UTAMA */
    .detail-card {
        background: #faf7f3;
        border-radius: 18px;
        width: 75%;
        box-shadow: 0 6px 16px rgba(90, 70, 54, 0.18);
        border: 1px solid #d8cfc2;
    }

    .room-title {
        color: #5a4636;
        font-weight: bold;
    }

    /* =======================
        SLIDER FOTO
    ==========================*/
    .slider-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        position: relative;
        width: 100%;
    }

    .slider-wrapper {
        width: 260px;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(90,70,54,0.25);
        border: 1px solid #d8cfc2;
    }

    .slider-track {
        display: flex;
        transition: transform 0.4s ease;
    }

    .slide-img {
        width: 260px;
        height: 180px;
        object-fit: cover;
        border-radius: 12px;
    }

    .slider-btn {
        background: #7b5f4b;
        border: none;
        padding: 8px 12px;
        font-size: 24px;
        border-radius: 50%;
        color: white;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(90,70,54,0.3);
        transition: 0.2s;
    }

    .slider-btn:hover {
        transform: scale(1.1);
        background: #5d4738;
    }

    /* TABLE DETAIL */
    .detail-table th {
        width: 180px;
        color: #5a4636;
        font-weight: 700;
    }

    .detail-table td {
        color: #3d332b;
        font-weight: 500;
    }

    /* BUTTON BACK */
    .btn-back {
        background: linear-gradient(45deg, #7b5f4b, #a08974);
        color: white;
        border-radius: 10px;
        padding: 8px 16px;
        transition: 0.2s;
    }
    .btn-back:hover {
        transform: scale(1.05);
        background: #5d4738;
    }

</style>

<script>
    let currentSlide = 0;
    const track = document.querySelector('.slider-track');
    const slides = document.querySelectorAll('.slide-img');
    const totalSlides = slides.length;

    function updateSlide() {
        track.style.transform = `translateX(-${currentSlide * 260}px)`;
    }

    function nextSlide() {
        if (currentSlide < totalSlides - 1) {
            currentSlide++;
            updateSlide();
        }
    }

    function prevSlide() {
        if (currentSlide > 0) {
            currentSlide--;
            updateSlide();
        }
    }
</script>

@endsection
