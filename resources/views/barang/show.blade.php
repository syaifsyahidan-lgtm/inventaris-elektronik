@extends('layouts.app')

@section('title', 'Detail Barang - ' . $barang->nama_barang)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2 text-info"></i>Detail Informasi Barang</h5>
                <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <table class="table table-bordered mb-4">
                    <tr>
                        <th style="width: 30%" class="bg-light">Kode Barang</th>
                        <td><span class="badge bg-secondary fs-6">{{ $barang->kode_barang }}</span></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Nama Barang</th>
                        <td class="fw-bold fs-5">{{ $barang->nama_barang }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Kategori</th>
                        <td><span class="badge bg-info text-dark">{{ $barang->kategori }}</span></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Stok Tersedia</th>
                        <td>
                            <span class="fw-bold {{ $barang->stok <= 5 ? 'text-danger' : 'text-success' }}">
                                {{ $barang->stok }} unit
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="bg-light">Harga Satuan</th>
                        <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Total Nilai Stok</th>
                        <td class="fw-bold text-primary">Rp {{ number_format($barang->stok * $barang->harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Deskripsi</th>
                        <td>{{ $barang->deskripsi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Terakhir Diperbarui</th>
                        <td class="text-muted small">{{ $barang->updated_at->format('d M Y, H:i') }} WIB</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i> Edit Data
                    </a>
                    <form action="{{ route('barang.destroy', $barang) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
