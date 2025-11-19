@extends('layout')

@section('content')

<div class="p-4">

    {{-- Judul --}}
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #5b4636;">TIWS Hotel Dashboard</h1>
    </div>

    <div class="row g-4">

        {{-- 🛏 Total Kamar --}}
        <div class="col-md-4">
            <div class="dashboard-card cute-1">
                <div class=" d-flex align-items-center">
                    <div class="icon-wrapper cute-icon-1">🛏</div>
                    <div>
                        <h6 class="label">Total Kamar</h6>
                        <h3 class="value counter" data-count="{{ $totalKamar ?? 0 }}">0</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- 🗂️ Total Tipe Kamar --}}
        <div class="col-md-4">
            <div class="dashboard-card cute-2">
                <div class="d-flex align-items-center">
                    <div class="icon-wrapper cute-icon-2">🗂️</div>
                    <div>
                        <h6 class="label">Total Tipe Kamar</h6>
                        <h3 class="value counter" data-count="{{ $totalTipe ?? 0 }}">0</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- 📅 Total Reservasi --}}
        <div class="col-md-4">
            <div class="dashboard-card cute-3">
                <div class="d-flex align-items-center">
                    <div class="icon-wrapper cute-icon-3">📅</div>
                    <div>
                        <h6 class="label">Total Reservasi</h6>
                        <h3 class="value counter" data-count="{{ $totalReservasi ?? 0 }}">0</h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<style>

    /* === BACKGROUND === */
    body {
        background: linear-gradient(135deg, #efe7db, #e7ddcf, #dcd3c9) !important;
    }

    /* === CARDS === */
    .dashboard-card {
        border-radius: 20px;
        padding: 25px;
        color: #4e3f32;
        transition: .25s;
        border: none;
    }

    .cute-1 { background: #faedde; box-shadow: 0 5px 12px rgba(120, 90, 60, 0.25); }
    .cute-2 { background: #f2e6d7; box-shadow: 0 5px 12px rgba(110, 85, 65, 0.25); }
    .cute-3 { background: #f7ebd0; box-shadow: 0 5px 12px rgba(130, 100, 60, 0.25); }

    .dashboard-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.10);
    }

    /* === ICONS === */
    .icon-wrapper {
        width: 62px;
        height: 62px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-right: 15px;
    }

    .cute-icon-1 { background: #d5b99b; }
    .cute-icon-2 { background: #c7b29c; }
    .cute-icon-3 { background: #d8c3a1; }

    /* Text */
    .label {
        font-size: 15px;
        font-weight: 600;
        color: #5b4636;
    }

    .value {
        font-size: 32px;
        font-weight: bold;
        color: #4e3f32;
    }

</style>

<script>
    // Counter animation
    document.querySelectorAll('.counter').forEach(el => {
        let count = 0;
        const target = +el.getAttribute('data-count');
        const increment = target / 80;

        const interval = setInterval(() => {
            count += increment;
            if (count >= target) {
                el.textContent = target;
                clearInterval(interval);
            } else {
                el.textContent = Math.floor(count);
            }
        }, 15);
    });
</script>

@endsection
