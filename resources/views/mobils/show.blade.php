@extends('layouts.app')

@section('title', 'Detail Mobil')

@section('content')
        <div class="container-fluid px-4">
            <h1 class="mt-4">Detail Mobil</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('mobils.index') }}">Data Mobil</a></li>
                <li class="breadcrumb-item active">Detail Mobil</li>
            </ol>

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-car me-1"></i>
                    {{ $mobil->merk }} {{ $mobil->model }}
                    <span class="float-end">
                        @if($mobil->tersedia)
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Terjual</span>
                        @endif
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Gambar Mobil -->
                        <div class="col-md-4">
                            <div class="text-center">
                                @if($mobil->gambar)
                                    <img src="{{ Storage::url($mobil->gambar) }}" alt="{{ $mobil->merk }}"
                                        class="img-fluid rounded shadow" style="max-height: 300px; width: auto;">
                                @else
                                    <img src="https://via.placeholder.com/400x300/cccccc/969696?text=No+Image" alt="No Image"
                                        class="img-fluid rounded">
                                @endif
                            </div>

                            <div class="mt-4 text-center">
                                <h3 class="text-primary fw-bold">{{ $mobil->harga_formatted }}</h3>
                                <div class="btn-group mt-3" role="group">
                                    <a href="{{ route('mobils.edit', $mobil->id) }}" class="btn btn-warning">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('mobils.destroy', $mobil->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus mobil ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                    <a href="{{ route('mobils.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-1"></i>Kembali
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Mobil -->
                        <div class="col-md-8">
                            <h4 class="mb-4">Informasi Mobil</h4>

                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">Merk</th>
                                            <td>{{ $mobil->merk }}</td>
                                        </tr>
                                        <tr>
                                            <th>Model</th>
                                            <td>{{ $mobil->model }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tahun</th>
                                            <td>{{ $mobil->tahun }}</td>
                                        </tr>
                                        <tr>
                                            <th>Warna</th>
                                            <td>
                                                @php
    $warna = strtolower($mobil->warna);
    $bgColor = '#6c757d'; // default
    $textColor = '#ffffff'; // default

    switch ($warna) {
        case 'putih':
            $bgColor = '#f8f9fa';
            $textColor = '#000000';
            break;
        case 'hitam':
            $bgColor = '#212529';
            $textColor = '#ffffff';
            break;
        case 'merah':
            $bgColor = '#dc3545';
            $textColor = '#ffffff';
            break;
        case 'biru':
            $bgColor = '#0d6efd';
            $textColor = '#ffffff';
            break;
        case 'hijau':
            $bgColor = '#198754';
            $textColor = '#ffffff';
            break;
        case 'kuning':
            $bgColor = '#ffc107';
            $textColor = '#000000';
            break;
        case 'silver':
        case 'perak':
            $bgColor = '#adb5bd';
            $textColor = '#000000';
            break;
        case 'abu-abu':
            $bgColor = '#6c757d';
            $textColor = '#ffffff';
            break;
        case 'orange':
            $bgColor = '#fd7e14';
            $textColor = '#ffffff';
            break;
        case 'ungu':
            $bgColor = '#6f42c1';
            $textColor = '#ffffff';
            break;
        case 'pink':
            $bgColor = '#d63384';
            $textColor = '#ffffff';
            break;
        case 'coklat':
            $bgColor = '#8b4513';
            $textColor = '#ffffff';
            break;
        case 'emas':
            $bgColor = '#ffd700';
            $textColor = '#000000';
            break;
    }
                                                @endphp
                                                <span class="badge 
                                                            @if(in_array(strtolower($mobil->warna), ['putih', 'silver', 'kuning', 'orange', 'emas'])) 
                                                                bg-warning text-dark
                                                            @elseif(in_array(strtolower($mobil->warna), ['hitam', 'merah', 'biru', 'hijau', 'ungu', 'pink', 'coklat']))
                                                                bg-dark text-white
                                                            @else
                                                                bg-secondary text-white
                                                            @endif">
                                                    {{ $mobil->warna }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Tipe Bahan Bakar</th>
                                            <td>{{ $mobil->tipe_bahan_bakar }}</td>
                                        </tr>
                                        <tr>
                                            <th>Kapasitas Mesin</th>
                                            <td>{{ number_format($mobil->kapasitas_mesin, 0, ',', '.') }} cc</td>
                                        </tr>
                                    </table>
                                </div>

                                <div class="col-md-6">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">Jumlah Tempat Duduk</th>
                                            <td>{{ $mobil->jumlah_tempat_duduk }} orang</td>
                                        </tr>
                                        <tr>
                                            <th>Transmisi</th>
                                            <td>{{ $mobil->transmisi }}</td>
                                        </tr>
                                        <tr>
                                            <th>Kilometer</th>
                                            <td>{{ number_format($mobil->kilometer, 0, ',', '.') }} km</td>
                                        </tr>
                                        <tr>
                                            <th>Nomor Plat</th>
                                            <td>{{ $mobil->nomor_plat ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nomor Rangka</th>
                                            <td>
                                                <small>{{ $mobil->nomor_rangka ?? '-' }}</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Nomor Mesin</th>
                                            <td>
                                                <small>{{ $mobil->nomor_mesin ?? '-' }}</small>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mt-4">
                                <h5>Deskripsi</h5>
                                <div class="card">
                                    <div class="card-body">
                                        @if($mobil->deskripsi)
                                            {{ $mobil->deskripsi }}
                                        @else
                                            <p class="text-muted fst-italic">Tidak ada deskripsi</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi Tambahan -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-calendar me-1"></i> Informasi Waktu</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-1">
                                                <strong>Tanggal Masuk:</strong><br>
                                                {{ $mobil->tanggal_masuk ? $mobil->tanggal_masuk->format('d F Y') : '-' }}
                                            </p>
                                            <p class="mb-0">
                                                <strong>Terakhir Diupdate:</strong><br>
                                                {{ $mobil->updated_at->format('d F Y H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-info-circle me-1"></i> Status</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-2">
                                                <strong>Status:</strong>
                                                @if($mobil->tersedia)
                                                    <span class="badge bg-success">Tersedia untuk Dijual</span>
                                                @else
                                                    <span class="badge bg-danger">Sudah Terjual</span>
                                                @endif
                                            </p>
                                            <p class="mb-0">
                                                <strong>ID Mobil:</strong><br>
                                                <code>{{ $mobil->id }}</code>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection