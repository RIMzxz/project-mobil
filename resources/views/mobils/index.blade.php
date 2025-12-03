@extends('layouts.app')

@section('title', 'Data Mobil')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mt-4">
                <i class="fas fa-car me-2"></i>Data Mobil
            </h1>
            <a href="{{ route('mobils.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Tambah Mobil
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Daftar Mobil
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%"
                        cellspacing="0">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Merk & Model</th>
                                <th>Tahun</th>
                                <th>Warna</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mobils as $mobil)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if($mobil->gambar)
                                            <img src="{{ Storage::url($mobil->gambar) }}" alt="{{ $mobil->merk }}"
                                                class="img-thumbnail" style="width: 80px; height: 60px; object-fit: cover;">
                                        @else
                                            <img src="https://via.placeholder.com/80x60/cccccc/969696?text=No+Image" alt="No Image"
                                                class="img-thumbnail">
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $mobil->merk }}</strong><br>
                                        <small class="text-muted">{{ $mobil->model }}</small>
                                    </td>
                                    <td>{{ $mobil->tahun }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $mobil->warna }}</span>
                                    </td>
                                    <td>
                                        <strong class="text-primary">Rp {{ number_format($mobil->harga, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        @if($mobil->tersedia)
                                            <span class="badge bg-success">Tersedia</span>
                                        @else
                                            <span class="badge bg-danger">Terjual</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('mobils.show', $mobil->id) }}" class="btn btn-info btn-sm"
                                                title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('mobils.edit', $mobil->id) }}" class="btn btn-warning btn-sm"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('mobils.destroy', $mobil->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus mobil ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-car fa-3x mb-3"></i>
                                            <p>Belum ada data mobil.</p>
                                            <a href="{{ route('mobils.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus"></i> Tambah Mobil Pertama
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($mobils->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $mobils->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // DataTable initialization (optional)
        $(document).ready(function () {
            $('#dataTable').DataTable({
                pageLength: 10,
                responsive: true,
                order: [[0, 'desc']]
            });
        });
    </script>
@endpush