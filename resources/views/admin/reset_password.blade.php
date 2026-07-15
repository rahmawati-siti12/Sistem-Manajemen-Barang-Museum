@extends('layout.admin')

@section('title', 'Reset Password')

@section('konten')

<div class="bg-page"></div>

<style>
    .bg-page {
        position: fixed;
        inset: 0;
        background: url("{{ asset('images/background_crud.jpeg') }}") center/cover no-repeat fixed;
        filter: brightness(0.55);
        z-index: -1;
    }

    .glass-box {
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 25px 35px;
        border: 1px solid rgba(255,255,255,0.25);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        margin-top: 40px;
        margin-bottom: 160px;
        max-width: 650px;
        margin-left: auto;
        margin-right: auto;
    }

    .header-box {
        background: rgba(160, 140, 125, 0.35);
        backdrop-filter: blur(10px);
        border-radius: 14px;
        padding: 14px 25px;
        border: 1px solid rgba(255,255,255,0.25);
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        text-align: center;
    }

    .header-box h4 i {
        font-size: 26px;
    }

    .form-control {
        background: rgba(255,255,255,0.9);
        border-radius: 12px;
    }

    .btn-save {
        background: #8B6F57;
        border: none;
        padding: 10px 18px;
        color: white;
        border-radius: 12px;
        font-weight: 600;
        width: 100%;
    }

    .btn-save:hover {
        background: #6f5844;
    }

    .btn-cancel {
        border-radius: 12px;
        padding: 10px 18px;
    }
</style>

<div class="glass-box">
    <div class="header-box">
        <h4 class="m-0 d-flex align-items-center gap-2">
            <i class="fa-solid fa-key"></i>
            Reset Password: {{ $user->nama }}
        </h4>
    </div>

    <form action="{{ route('user.reset_password.submit', $user->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label text-white">Password Baru</label>
            <input type="password" name="password" class="form-control" required>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label text-white">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn-save mt-3">Reset Password</button>
        <a href="{{ route('user.index') }}" class="btn btn-outline-light btn-cancel w-100 mt-2">Batal</a>
    </form>

</div>

@section('hide_footer')

@endsection
