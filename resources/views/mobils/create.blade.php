@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">{{ $title }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('mobils.index') }}">Data Mobil</a></li>
            <li class="breadcrumb-item active">{{ $title }}</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-car me-1"></i>
                Form {{ $title }}
            </div>
            <div class="card-body">
                <form action="{{ isset($mobil) ? route('mobils.update', $mobil->id) : route('mobils.store') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($mobil))
                        @method('PUT')
                    @endif

                    <div class="row">
                        <!-- Kolom 1 -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="merk" class="form-label">Merk <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('merk') is-invalid @enderror" id="merk"
                                    name="merk" value="{{ old('merk', $mobil->merk ?? '') }}" required>
                                @error('merk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('model') is-invalid @enderror" id="model"
                                    name="model" value="{{ old('model', $mobil->model ?? '') }}" required>
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('tahun') is-invalid @enderror" id="tahun"
                                    name="tahun" value="{{ old('tahun', $mobil->tahun ?? '') }}" min="1900"
                                    max="{{ date('Y') + 1 }}" required>
                                @error('tahun')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="warna" class="form-label">Warna <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('warna') is-invalid @enderror" id="warna"
                                    name="warna" value="{{ old('warna', $mobil->warna ?? '') }}" required>
                                @error('warna')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga"
                                    name="harga" value="{{ old('harga', $mobil->harga ?? '') }}" min="0" step="100000"
                                    required>
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Kolom 2 -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tipe_bahan_bakar" class="form-label">Tipe Bahan Bakar <span
                                        class="text-danger">*</span></label>
                                <select class="form-control @error('tipe_bahan_bakar') is-invalid @enderror"
                                    id="tipe_bahan_bakar" name="tipe_bahan_bakar" required>
                                    <option value="">Pilih...</option>
                                    <option value="Bensin" {{ old('tipe_bahan_bakar', $mobil->tipe_bahan_bakar ?? '') == 'Bensin' ? 'selected' : '' }}>Bensin</option>
                                    <option value="Solar" {{ old('tipe_bahan_bakar', $mobil->tipe_bahan_bakar ?? '') == 'Solar' ? 'selected' : '' }}>Solar</option>
                                    <option value="Listrik" {{ old('tipe_bahan_bakar', $mobil->tipe_bahan_bakar ?? '') == 'Listrik' ? 'selected' : '' }}>Listrik</option>
                                    <option value="Hybrid" {{ old('tipe_bahan_bakar', $mobil->tipe_bahan_bakar ?? '') == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                                </select>
                                @error('tipe_bahan_bakar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kapasitas_mesin" class="form-label">Kapasitas Mesin (cc) <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('kapasitas_mesin') is-invalid @enderror"
                                    id="kapasitas_mesin" name="kapasitas_mesin"
                                    value="{{ old('kapasitas_mesin', $mobil->kapasitas_mesin ?? '') }}" min="0" max="10000"
                                    required>
                                @error('kapasitas_mesin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="jumlah_tempat_duduk" class="form-label">Jumlah Tempat Duduk <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('jumlah_tempat_duduk') is-invalid @enderror"
                                    id="jumlah_tempat_duduk" name="jumlah_tempat_duduk"
                                    value="{{ old('jumlah_tempat_duduk', $mobil->jumlah_tempat_duduk ?? '') }}" min="1"
                                    max="20" required>
                                @error('jumlah_tempat_duduk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="transmisi" class="form-label">Transmisi <span
                                        class="text-danger">*</span></label>
                                <select class="form-control @error('transmisi') is-invalid @enderror" id="transmisi"
                                    name="transmisi" required>
                                    <option value="">Pilih...</option>
                                    <option value="Manual" {{ old('transmisi', $mobil->transmisi ?? '') == 'Manual' ? 'selected' : '' }}>Manual</option>
                                    <option value="Automatic" {{ old('transmisi', $mobil->transmisi ?? '') == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                                    <option value="CVT" {{ old('transmisi', $mobil->transmisi ?? '') == 'CVT' ? 'selected' : '' }}>CVT</option>
                                </select>
                                @error('transmisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kilometer" class="form-label">Kilometer <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('kilometer') is-invalid @enderror"
                                    id="kilometer" name="kilometer" value="{{ old('kilometer', $mobil->kilometer ?? '') }}"
                                    min="0" required>
                                @error('kilometer')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Baris 2 -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nomor_plat" class="form-label">Nomor Plat</label>
                                <input type="text" class="form-control @error('nomor_plat') is-invalid @enderror"
                                    id="nomor_plat" name="nomor_plat"
                                    value="{{ old('nomor_plat', $mobil->nomor_plat ?? '') }}">
                                @error('nomor_plat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nomor_rangka" class="form-label">Nomor Rangka</label>
                                <input type="text" class="form-control @error('nomor_rangka') is-invalid @enderror"
                                    id="nomor_rangka" name="nomor_rangka"
                                    value="{{ old('nomor_rangka', $mobil->nomor_rangka ?? '') }}">
                                @error('nomor_rangka')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nomor_mesin" class="form-label">Nomor Mesin</label>
                                <input type="text" class="form-control @error('nomor_mesin') is-invalid @enderror"
                                    id="nomor_mesin" name="nomor_mesin"
                                    value="{{ old('nomor_mesin', $mobil->nomor_mesin ?? '') }}">
                                @error('nomor_mesin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi"
                                    name="deskripsi" rows="3">{{ old('deskripsi', $mobil->deskripsi ?? '') }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="gambar" class="form-label">Gambar Mobil</label>
                                <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar"
                                    name="gambar" accept="image/*">
                                @error('gambar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB)</small>
                                @if(isset($mobil) && $mobil->gambar)
                                    <div class="mt-2">
                                        <p>Gambar saat ini:</p>
                                        <img src="{{ Storage::url($mobil->gambar) }}" alt="{{ $mobil->merk }}"
                                            class="img-thumbnail" style="width: 150px; height: auto;">
                                    </div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label for="tersedia" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('tersedia') is-invalid @enderror" id="tersedia"
                                    name="tersedia" required>
                                    <option value="1" {{ old('tersedia', $mobil->tersedia ?? '1') == '1' ? 'selected' : '' }}>
                                        Tersedia</option>
                                    <option value="0" {{ old('tersedia', $mobil->tersedia ?? '') == '0' ? 'selected' : '' }}>
                                        Terjual</option>
                                </select>
                                @error('tersedia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan
                        </button>
                        <a href="{{ route('mobils.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection