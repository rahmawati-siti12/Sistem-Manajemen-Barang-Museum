@extends('layout.admin')

@section('title', 'Tambah User')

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
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        width: 100%;
        max-width: 700px;
        color: white;
    }

    .glass-form h3 {
        font-weight: 600;
        color: white;
    }

    .glass-form .form-control,
    .glass-form select {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 12px;
    }

    .btn-save {
        background-color: #8B6F57 !important;
        border-color: #8B6F57 !important;
        color: white !important;
        padding: 10px;
        border-radius: 12px;
        font-weight: 600;
    }

    .btn-save:hover {
        background-color: #6d5542 !important;
    }

    .btn-cancel {
        padding: 10px;
        border-radius: 12px;
        font-weight: 600;
    }
</style>

<div class="bg-page"></div>
<div class="center-card">
    <div class="glass-form">

        <h3 class="text-center mb-4">Tambah User Baru</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/user/simpan') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" value="{{ old('nama') }}" required>
                @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required>
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            
            <button type="submit" class="btn btn-save w-100 mt-2">Simpan</button>
            <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-cancel w-100 mt-2">Batal</a>

        </form>

    </div>
</div>

@section('hide_footer')

@endsection
