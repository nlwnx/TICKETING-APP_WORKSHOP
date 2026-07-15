@extends('layouts.admin_layouts')

@section('title', 'Tambah Event')

@section('content')
<div class="container mx-auto p-6">
    <div class="mb-4">
        <a href="{{ route('admin.events.index') }}" class="btn btn-ghost btn-sm">
            &larr; Kembali
        </a>
    </div>

    <div class="card bg-base-100 shadow-md">
        <div class="card-body">
            <h2 class="card-title mb-4">Tambah Event</h2>

            @if ($errors->any())
                <div class="alert alert-error mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="block">
                            <span class="text-sm font-medium">Judul Event</span>
                            <span class="text-error">*</span>
                        </label>
                        <input
                            type="text"
                            name="judul"
                            value="{{ old('judul') }}"
                            class="input input-bordered w-full"
                        >
                    </div>

                    <div class="space-y-2">
                        <label class="block">
                            <span class="text-sm font-medium">Kategori</span>
                            <span class="text-error">*</span>
                        </label>
                        <select name="kategori_id" class="select select-bordered w-full">
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="block">
                            <span class="text-sm font-medium">Lokasi</span>
                            <span class="text-error">*</span>
                        </label>
                        <input
                            type="text"
                            name="lokasi"
                            value="{{ old('lokasi') }}"
                            class="input input-bordered w-full"
                        >
                    </div>

                    <div class="space-y-2">
                        <label class="block">
                            <span class="text-sm font-medium">Tanggal & Waktu</span>
                            <span class="text-error">*</span>
                        </label>
                        <input
                            type="datetime-local"
                            name="tanggal_waktu"
                            value="{{ old('tanggal_waktu') }}"
                            class="input input-bordered w-full"
                        >
                    </div>

                    <div class="space-y-2">
                        <label class="block">
                            <span class="text-sm font-medium">Gambar</span>
                            <span class="text-xs text-base-content/60">(max 2MB)</span>
                        </label>
                        <input
                            type="file"
                            name="gambar"
                            id="gambar"
                            accept="image/jpg,image/jpeg,image/png"
                            class="file-input file-input-bordered w-full"
                            onchange="previewImage(event)"
                        >
                    </div>

                    <div class="space-y-2">
                        <div id="imagePreviewContainer" class="hidden">
                            <span class="text-sm font-medium">Preview</span>
                            <img id="imagePreview" src="" alt="Preview" class="mt-2 w-32 h-32 object-cover rounded-lg">
                        </div>
                    </div>

                    <div class="space-y-2 md:col-span-2">
                        <label class="block">
                            <span class="text-sm font-medium">Deskripsi</span>
                            <span class="text-error">*</span>
                        </label>
                        <textarea
                            name="deskripsi"
                            rows="4"
                            class="textarea textarea-bordered w-full"
                        >{{ old('deskripsi') }}</textarea>
                    </div>
                </div>

                <div class="divider"></div>

                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-lg">Tiket</h3>
                    <button type="button" class="btn btn-primary btn-sm" onclick="addTiket()">
                        + Tambah Tiket
                    </button>
                </div>

                <div id="tiketContainer" class="space-y-4"></div>

                <div class="card-actions justify-end mt-6">
                    <a href="{{ route('admin.events.index') }}" class="btn btn-ghost">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let tiketIndex = 0;

    function previewImage(event) {
        const file = event.target.files[0];
        const previewContainer = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('imagePreview');

        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            previewContainer.classList.add('hidden');
        }
    }

    function addTiket() {
        const container = document.getElementById('tiketContainer');
        const index = tiketIndex;

        const card = document.createElement('div');
        card.className = 'card bg-base-200 p-4';
        card.id = `tiket-${index}`;

        card.innerHTML = `
            <div class="flex justify-between items-center mb-3">
                <span class="font-medium">Tiket #${index + 1}</span>
                <button type="button" class="btn btn-error btn-xs" onclick="removeTiket(${index})">
                    Hapus
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium">Tipe Tiket</span>
                        <span class="text-error">*</span>
                    </label>
                    <select name="tikets[${index}][tipe]" class="select select-bordered w-full">
                        <option value="reguler">Reguler</option>
                        <option value="premium">Premium</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium">Harga</span>
                        <span class="text-error">*</span>
                    </label>
                    <input type="number" name="tikets[${index}][harga]" min="0" class="input input-bordered w-full">
                </div>
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium">Stok</span>
                        <span class="text-error">*</span>
                    </label>
                    <input type="number" name="tikets[${index}][stok]" min="0" class="input input-bordered w-full">
                </div>
            </div>
        `;

        container.appendChild(card);
        tiketIndex++;
    }

    function removeTiket(index) {
        const card = document.getElementById(`tiket-${index}`);
        if (card) {
            card.remove();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        addTiket();
    });
</script>
@endsection