@extends('layout')

@section('content')

<a href="{{ route('user.index') }}" class="btn btn-secondary mb-3">
    ⬅ Kembali
</a>

{{-- Pesan error --}}
@if ($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('user.update', $user->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-2">
        <label class="form-label">Nama</label>
        <input
            class="form-control"
            name="name"
            value="{{ old('name', $user->name) }}"
            required
        >
    </div>

    <div class="mb-2">
        <label class="form-label">Username</label>
        <input
            class="form-control"
            name="username"
            value="{{ old('username', $user->username) }}"
            required
        >
    </div>

    <div class="mb-2">
        <label class="form-label">Password Baru <small>(kosongkan jika tidak ingin mengganti)</small></label>
        <input
            type="password"
            class="form-control"
            name="password"
            placeholder="Isi hanya jika ingin mengubah password"
        >
    </div>

    <button class="btn btn-success">
        💾 Simpan Perubahan
    </button>
</form>

@endsection
