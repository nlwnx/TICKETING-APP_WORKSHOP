@extends('layouts.admin_layouts')

@section('title', 'Manajemen Event')

@section('content')

<div class="container mx-auto p-10">
    <div class="flex">
        <h1 class="text-3xl font-semibold mb-4">Manajemen Event</h1>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary ml-auto">Tambah Event</a>
    </div>

    @if (session('success'))
        <div role="alert" class="alert alert-success mb-4">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="alert alert-error mb-4">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="rounded-box bg-white p-5 shadow-xs mb-6">
        <form method="GET" action="{{ route('admin.events.index') }}" class="flex flex-wrap gap-4 items-end">
            <div class="form-control w-full max-w-xs">
                <label class="label mb-2">
                    <span class="label-text">Cari</span>
                </label>
                <input
                    type="text"
                    name="search"
                    placeholder="Cari judul atau lokasi..."
                    value="{{ request('search') }}"
                    class="input input-bordered w-full"
                >
            </div>

            <div class="form-control w-full max-w-xs">
                <label class="label mb-2">
                    <span class="label-text">Kategori</span>
                </label>
                <select name="kategori_id" class="select select-bordered w-full">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-control w-full max-w-xs">
                <label class="label mb-2">
                    <span class="label-text">Urutkan</span>
                </label>
                <select name="sort" class="select select-bordered w-full">
                    <option value="asc" @selected(request('sort', 'asc') == 'asc')>Tanggal Terdekat</option>
                    <option value="desc" @selected(request('sort') == 'desc')>Tanggal Terjauh</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.events.index') }}" class="btn">Reset</a>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
        <table class="table">
            <!-- head -->
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>
                            <img
                                src="{{ $event->image_url }}"
                                alt="{{ $event->judul }}"
                                class="w-16 h-16 object-cover rounded-lg"
                            >
                        </td>
                        <td>{{ $event->judul }}</td>
                        <td>{{ $event->kategori->nama ?? '-' }}</td>
                        <td>{{ $event->tanggal_waktu->format('d M Y, H:i') }}</td>
                        <td>{{ $event->lokasi }}</td>
                        <td>
                            @php
                                $badgeClass = match ($event->status) {
                                    'Upcoming' => 'badge-info',
                                    'Ongoing' => 'badge-success',
                                    'Completed' => 'badge-neutral',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $event->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-sm btn-primary mr-2">
                                View
                            </a>
                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-primary mr-2">
                                Edit
                            </a>
                            <button
                                class="btn btn-sm bg-red-500 text-white"
                                onclick="openDeleteModal(this)"
                                data-id="{{ $event->id }}"
                            >
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada event.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $events->appends(request()->except('page'))->links() }}
    </div>
</div>

<!-- Delete Modal -->
<dialog id="delete_modal" class="modal">
    <form method="POST" class="modal-box">
        @csrf
        @method('DELETE')

        <h3 class="text-lg font-bold mb-4">Hapus Event</h3>
        <p>Apakah Anda yakin ingin menghapus event ini? Tindakan ini tidak bisa dibatalkan.</p>
        <div class="modal-action">
            <button class="btn btn-error text-white" type="submit">Hapus</button>
            <button class="btn" onclick="delete_modal.close()" type="reset">Batal</button>
        </div>
    </form>
</dialog>

<script>
    function openDeleteModal(button) {
        const id = button.dataset.id;
        const form = document.querySelector('#delete_modal form');

        // Set action dengan parameter ID
        form.action = `{{ url('/admin/events') }}/${id}`;

        delete_modal.showModal();
    }
</script>

@endsection