@extends('layout.admin')

@section('title', 'Kelola Lokasi')

@section('konten')

<div class="glass-wrapper">

@push('styles')
<style>
    .header-glass {
        background: rgba(160, 140, 125, 0.35);
        backdrop-filter: blur(10px);
        border-radius: 14px;
        padding: 14px 25px;
        border: 1px solid rgba(255,255,255,0.2);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);

        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
    }

    .header-glass h4 i {
        font-size: 26px;
    }

    .btn-tambah {
        background: #8B6F57;
        border: none;
        color: white;
        padding: 7px 16px;
        border-radius: 18px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-tambah:hover {
        background: #6d5542;
        color: white;
    }

    .search-box {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 20px;
        padding: 6px 12px;
        display: flex;
        align-items: center;
        width: 240px;
    }
    .search-box input {
        outline: none;
        border: none;
        background: transparent;
        width: 100%;
    }

    table {
        background: rgba(255,255,255,0.95) !important;
        border-radius: 14px !important;
        overflow: hidden;
    }

    thead {
        background: rgba(160, 140, 125, 0.7) !important;
        color: white !important;
    }

    tbody tr:hover {
        background: rgba(220,205,190,0.3);
    }

    .btn-outline-primary,
    .btn-outline-danger {
        border-radius: 10px;
    }

    @media (max-width: 768px) {
        .header-glass {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }

        .search-box {
            width: 100%;
        }

        .btn-tambah {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush
    <div class="header-glass mb-4">
        <h4 class="m-0 d-flex align-items-center gap-2">
            <i class="fa-solid fa-location-dot"></i>
            Kelola Lokasi
        </h4>

        <div class="d-flex align-items-center gap-2">

            <a href="{{ url('/tambah-lokasi') }}" class="btn-tambah d-flex align-items-center gap-2">
                <i class="fa fa-plus-circle"></i> Tambah
            </a>

            <form action="{{ route('lokasi-barang') }}" method="GET" class="search-box">
                <i class="fa fa-search"></i>
                <input type="text" name="cari" placeholder="Cari Lokasi..." value="{{ request('cari') }}">
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>ID Lokasi</th>
                    <th>Nama Lokasi</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data as $item)
                @php
                    $formattedId = 'LK' . str_pad($item->id_lokasi, 3, '0', STR_PAD_LEFT);
                @endphp

                <tr>
                    <td>{{ $formattedId }}</td>
                    <td>{{ $item->nama_lokasi }}</td>
                    <td>{{ $item->deskripsi }}</td>

                    <td>
                        <div class="d-flex justify-content-center gap-1">

                            <a href="{{ route('lokasi.edit', $item->id_lokasi) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-edit"></i>
                            </a>

                            <form action="{{ route('lokasi.hapus', $item->id_lokasi) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus lokasi?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>

@section('hide_footer', true)

@endsection
