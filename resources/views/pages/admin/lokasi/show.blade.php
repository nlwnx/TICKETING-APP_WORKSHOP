@extends('layouts.admin_layouts')

@section('title', 'Detail Lokasi')

@section('content')

<div class="container mx-auto p-10">
    <div class="mb-4">
        <a href="{{ route('admin.lokasi.index') }}" class="btn btn-ghost btn-sm">
            &larr; Kembali
        </a>
    </div>

    <div class="card bg-base-100 shadow-md">
        <div class="card-body">
            <h2 class="card-title mb-4">Detail Lokasi</h2>

            <div class="space-y-4">
                <div>
                    <span class="text-sm font-medium text-base-content/60">Nama Lokasi</span>
                    <p class="text-lg">{{ $lokasi->nama_lokasi }}</p>
                </div>

                <div>
                    <span class="text-sm font-medium text-base-content/60">Status</span>
                    <p>
                        <span class="badge {{ $lokasi->aktif === 'Y' ? 'badge-success' : 'badge-neutral' }}">
                            {{ $lokasi->aktif === 'Y' ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </p>
                </div>

                <div>
                    <span class="text-sm font-medium text-base-content/60">Dibuat pada</span>
                    <p>{{ $lokasi->created_at->format('d M Y, H:i') }}</p>
                </div>

                <div>
                    <span class="text-sm font-medium text-base-content/60">Terakhir diperbarui</span>
                    <p>{{ $lokasi->updated_at->format('d M Y, H:i') }}</p>
                </div>
            </div>

            <div class="card-actions justify-end mt-6">
                <a href="{{ route('admin.lokasi.edit', $lokasi) }}" class="btn btn-primary">Edit</a>
            </div>
        </div>
    </div>
</div>

@endsection
