@extends('layout.admin')

@section('title', 'User')

@section('konten')

<style>
    .header-box {
        background: rgba(160, 140, 125, 0.35);
        backdrop-filter: blur(10px);
        border-radius: 14px;
        padding: 14px 25px;
        border: 1px solid rgba(255,255,255,0.25);
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .header-box h4 i {
        font-size: 26px;
    }

    .search-bar {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 20px;
        padding: 6px 12px;
        display: flex;
        align-items: center;
        width: 250px;
    }

    .search-bar input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
    }

    .btn-add {
        background: #8B6F57;
        border: none;
        color: white;
        padding: 8px 18px;
        border-radius: 18px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-add:hover {
        background: #6a5240;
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
        background: rgba(220, 205, 190, 0.3);
        transition: 0.2s;
    }

    .btn-outline-primary,
    .btn-outline-danger,
    .btn-outline-warning {
        border-radius: 10px;
    }
</style>

<div class="bg-page"></div>

<div class="glass-wrapper">

    <div class="header-box mb-4">

        <h4 class="m-0 d-flex align-items-center gap-2">
            <i class="fa-solid fa-users"></i>
            Data Pengelola
        </h4>

        <div class="d-flex align-items-center gap-2">

            <a href="{{ url('user/tambah') }}" class="btn-add d-flex align-items-center gap-2">
                <i class="fa fa-plus-circle"></i> Tambah
            </a>

            <form action="{{ route('user.index') }}" method="GET" class="search-bar">
                <i class="fa fa-search"></i>
                <input type="search" name="cari" placeholder="Cari User..." value="{{ request('cari') }}">
            </form>

        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>ID User</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($data as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->nama }}</td>
                    <td>{{ $user->email }}</td>

                    <td>
                        <em>********</em>
                        <a href="{{ route('user.reset_password', $user->id) }}"
                           class="btn btn-sm btn-outline-warning">
                           <i class="fa fa-key"></i>
                        </a>
                    </td>

                    <td>
                        <div class="d-flex justify-content-center gap-1">

                            <a href="{{ route('user.edit', $user->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-edit"></i>
                            </a>

                            <form action="{{ route('user.hapus', $user->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="6">Tidak ada data user.</td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@section('hide_footer', true)

@endsection
