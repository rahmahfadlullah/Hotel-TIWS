@extends('layout')

@section('content')

<a href="{{ route('user.index') }}" class="btn btn-secondary mb-3">
    ⬅ Kembali
</a>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('user.store') }}">
@csrf

<div class="mb-2">
    <label class="form-label">Nama</label>
    <input class="form-control" name="name" value="{{ old('name') }}" required>
</div>

<div class="mb-2">
    <label class="form-label">Username</label>
    <input class="form-control" name="username" value="{{ old('username') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" name="password" type="password" required>
    <small class="text-muted">Minimal 5 karakter</small>
</div>

<button class="btn btn-success">
    💾 Simpan
</button>

</form>

@endsection
