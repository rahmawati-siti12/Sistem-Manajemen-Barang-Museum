@extends('layout.admin')

@section('title', 'Laporan Statistik')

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

    table {
        background: rgba(255,255,255,0.95) !important;
        border-radius: 14px;
        overflow: hidden;
    }

    thead {
        background: rgba(160, 140, 125, 0.7) !important;
        color: white !important;
    }

    tbody tr:hover {
        background: rgba(220,205,190,0.3);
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

    <!-- Header -->
    <div class="header-glass mb-4">
        <h4 class="m-0 d-flex align-items-center gap-2">
            <i class="fa-solid fa-chart-bar"></i>
            Laporan Statistik
        </h4>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ url('/tambah-laporan') }}" class="btn-tambah d-flex align-items-center gap-2">
                <i class="fa fa-plus-circle"></i> Tambah
            </a>

            <form action="{{ route('laporan-statistik') }}" method="GET" class="search-box">
                <i class="fa fa-search"></i>
                <input type="text" name="cari" placeholder="Cari Laporan..." value="{{ request('cari') }}">
            </form>
        </div>
    </div>

    <!-- Tabel -->
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Deskripsi</th>
                    <th>File</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($data as $item)
                <tr>
                    <td>{{ 'LP' . str_pad($item->id_laporan, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $item->judul_laporan }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_laporan)->format('d M Y') }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($item->deskripsi, 60) }}</td>

                    <td>
                        @if ($item->file_laporan)
                            <a href="{{ asset('uploads/laporan/' . $item->file_laporan) }}"
                               target="_blank"
                               class="btn btn-sm btn-outline-success">
                                <i class="fa fa-download"></i>
                            </a>
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('laporan.edit', $item->id_laporan) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-edit"></i>
                            </a>

                            <form action="{{ route('laporan.hapus', $item->id_laporan) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="6">Tidak ada data laporan.</td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>

@section('hide_footer', true)

@endsection
