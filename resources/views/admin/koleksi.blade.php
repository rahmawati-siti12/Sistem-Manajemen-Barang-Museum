@extends('layout.admin')

@section('title', 'Kelola Koleksi')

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
        color: #fff;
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
        font-size: 14px;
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
            text-align: center;
            justify-content: center;
        }
    }
</style>
@endpush


    <div class="header-glass mb-4">
        <h4 class="m-0 d-flex align-items-center gap-2">
            <i class="fa-solid fa-landmark"></i>
            Kelola Koleksi
        </h4>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ url('/tambah-koleksi') }}" class="btn-tambah d-flex align-items-center gap-2">
                <i class="fa fa-plus-circle"></i> Tambah
            </a>

            <form action="{{ route('koleksi-barang') }}" method="GET" class="search-box">
                <i class="fa fa-search"></i>
                <input type="text" name="cari" placeholder="Cari Koleksi..." value="{{ request('cari') }}">
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Koleksi</th>
                    <th>Asal</th>
                    <th>Tahun</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data as $item)
                @php
                    $formattedId = 'ID' . str_pad($item->id_koleksi, 3, '0', STR_PAD_LEFT);
                @endphp

                <tr>
                    <td>{{ $formattedId }}</td>
                    <td>{{ $item->nama_koleksi }}</td>
                    <td>{{ $item->asal_koleksi }}</td>
                    <td>{{ $item->tahun_perolehan }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->lokasi->nama_lokasi ?? '-' }}</td>

                    <td>
                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" style="width: 55px; border-radius: 4px;">
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('koleksi.edit', $item->id_koleksi) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-edit"></i>
                            </a>

                            <form action="{{ route('koleksi.hapus', $item->id_koleksi) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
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
