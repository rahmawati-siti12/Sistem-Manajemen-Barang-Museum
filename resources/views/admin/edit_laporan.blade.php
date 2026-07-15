@extends('layout.admin')

@section('title', 'Edit Laporan')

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

        <h3 class="text-center mb-4">Edit Laporan</h3>

        <form action="{{ route('laporan.update', $laporan->id_laporan) }}" 
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">ID Laporan</label>
                <input type="text" class="form-control" 
                       value="{{ 'LP' . str_pad($laporan->id_laporan, 3, '0', STR_PAD_LEFT) }}" disabled>
                <small class="text-muted" style="color: white !important;">ID tidak dapat diubah.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Laporan</label>
                <input type="text" name="judul" class="form-control"
                       value="{{ old('judul', $laporan->judul_laporan) }}" required>
                @error('judul') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Laporan</label>
                <input type="date" name="tanggal" class="form-control"
                       value="{{ old('tanggal', \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('Y-m-d')) }}"
                       required>
                @error('tanggal') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
                @error('deskripsi') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">File Laporan (Opsional)</label>
                <input type="file" class="form-control" name="file_laporan" accept=".pdf,.doc,.docx">

                @if ($laporan->file_laporan)
                    <small class="mt-2 d-block">File saat ini:
                        <a href="{{ asset('uploads/laporan/' . $laporan->file_laporan) }}" target="_blank">
                            {{ $laporan->file_laporan }}
                        </a>
                    </small>
                @endif

                @error('file_laporan') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-update w-100 mt-2">Update</button>
            <a href="{{ route('laporan-statistik') }}" class="btn btn-outline-light btn-cancel w-100 mt-2">Batal</a>

        </form>

    </div>
</div>

@section('hide_footer')

@endsection
