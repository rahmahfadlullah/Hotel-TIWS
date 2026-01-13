@extends('layout')

@section('content')

<a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">
    ⬅ Kembali
</a>

<a href="{{ route('user.create') }}" class="btn btn-primary mb-3 ms-2">
    ➕ Tambah User
</a>

<table class="table table-bordered">
    <tr>
        <th>Nama</th>
        <th>Username</th>
        <th>Aksi</th>
    </tr>

    @foreach($users as $u)
    <tr>
        <td>{{ $u->name }}</td>
        <td>{{ $u->username }}</td>
        <td>
            {{-- Hanya boleh edit akun sendiri --}}
            @if(auth()->id() === $u->id)
                <a href="{{ route('user.edit', $u->id) }}" class="btn btn-warning btn-sm">
                    Edit Akun Saya
                </a>
            @else
                <span class="text-muted">—</span>
            @endif
        </td>
    </tr>
    @endforeach
</table>

@endsection
