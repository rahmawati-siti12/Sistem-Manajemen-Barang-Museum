@extends('layout.admin')

@section('title', 'Edit User')

@section('konten')

<style>
    .bg-page {
        position: fixed;
        inset: 0;
        background: url("{{ asset('images/background_crud.jpeg') }}") center/cover no-repeat fixed;
        filter: brightness(0.55);
        z-index: -1;
    }

    .center-card {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 25px;
        position: relative;
        z-index: 1;
    }

    .glass-form {
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 32px 50px;
        border: 1px solid rgba(255,255,255,0.25);
        width: 100%;
        max-width: 700px;
        color: white;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }

    .glass-form h3 {
        color: white;
        font-weight: 600;
    }

    .glass-form .form-control {
        background: rgba(255,255,255,0.9);
        border-radius: 12px;
    }

    .btn-update {
        background-color: #8B6F57 !important;
        border-color: #8B6F57 !important;
        color: #fff !important;
        border-radius: 12px;
        padding: 10px;
        font-weight: 600;
    }

    .btn-update:hover {
        background-color: #6d5542 !important;
    }

    .btn-cancel {
        border-radius: 12px;
        padding: 10px;
    }
</style>

<div class="bg-page"></div>

<div class="center-card">
    <div class="glass-form">

        <h3 class="text-center mb-4">Edit User</h3>

        <form action="{{ route('user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control"
                       value="{{ old('nama', $user->nama) }}" required>
                @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email', $user->email) }}" required>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control" autocomplete="new-password">
                <small class="text-light">Kosongkan jika tidak ingin mengubah password.</small>
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-update w-100 mt-2">Update</button>
            <a href="{{ route('user.index') }}" class="btn btn-outline-light btn-cancel w-100 mt-2">Batal</a>

        </form>

    </div>
</div>

@section('hide_footer')

@endsection
