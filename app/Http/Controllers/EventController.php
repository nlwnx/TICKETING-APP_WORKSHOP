<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventFormRequest;
use App\Models\Event;
use App\Models\Kategori; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        $event->load(['kategori', 'tikets', 'user']);

        $relatedEvents = Event::where('kategori_id', $event->kategori_id)
            ->where('id', '!=', $event->id)
            ->where('tanggal_waktu', '>', now())
            ->limit(4)
            ->get();

        return view('events.show', compact('event', 'relatedEvents'));
    }

    public function index(Request $request)
    {
        $kategoris = Kategori::all();

        $query = Event::with(['kategori', 'tikets']);

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $sort = $request->get('sort', 'asc');
        $query->orderBy('tanggal_waktu', $sort);

        $events = $query->paginate(10);

        return view('pages.admin.events.index', compact('events', 'kategoris'));
    }
    public function create()
    {
        $kategoris = Kategori::all();

        return view('pages.admin.events.create', compact('kategoris'));
    }

    public function store(EventFormRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('events', 'public');
        } else {
            $path = 'konser.jpg';
        }

        $event = Event::create([
            'user_id' => auth()->id(),
            'kategori_id' => $validated['kategori_id'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'tanggal_waktu' => $validated['tanggal_waktu'],
            'lokasi' => $validated['lokasi'],
            'gambar' => $path,
        ]);

        foreach ($validated['tikets'] as $tiket) {
            $event->tikets()->create([
                'tipe' => $tiket['tipe'],
                'harga' => $tiket['harga'],
                'stok' => $tiket['stok'],
            ]);
        }

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        $kategoris = Kategori::all();
        $hasSales = $event->hasSales();

        $tikets = $event->tikets->map(function ($tiket) {
            $tiket->terjual = $tiket->orders()->exists();
            return $tiket;
        });

        return view('pages.admin.events.edit', compact('event', 'kategoris', 'tikets', 'hasSales'));
    }

    public function update(EventFormRequest $request, Event $event)
    {
        $validated = $request->validated();
        if ($event->hasSales()) {
            $newTanggalWaktu = \Carbon\Carbon::parse($validated['tanggal_waktu']);

            if (! $event->tanggal_waktu->equalTo($newTanggalWaktu)) {
                return back()
                    ->withInput()
                    ->withErrors(['tanggal_waktu' => 'Tanggal dan waktu event tidak bisa diubah karena sudah ada penjualan tiket.']);
            }
        }


        $path = $event->gambar;

        if ($request->hasFile('gambar')) {
            
            if ($event->gambar && $event->gambar !== 'konser.jpg' && Storage::disk('public')->exists($event->gambar)) {
                Storage::disk('public')->delete($event->gambar);
            }

            $path = $request->file('gambar')->store('events', 'public');
        }

        $event->update([
            'kategori_id' => $validated['kategori_id'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'tanggal_waktu' => $validated['tanggal_waktu'],
            'lokasi' => $validated['lokasi'],
            'gambar' => $path,
        ]);

        
        $submittedIds = collect($validated['tikets'])->pluck('id')->filter()->toArray();
        $existingIds = $event->tikets->pluck('id')->toArray();

        foreach ($validated['tikets'] as $tiketData) {
            if (! empty($tiketData['id'])) {
                $event->tikets()->where('id', $tiketData['id'])->update([
                    'tipe' => $tiketData['tipe'],
                    'harga' => $tiketData['harga'],
                    'stok' => $tiketData['stok'],
                ]);
            } else {
                $event->tikets()->create([
                    'tipe' => $tiketData['tipe'],
                    'harga' => $tiketData['harga'],
                    'stok' => $tiketData['stok'],
                ]);
            }
        }

        if (! $event->hasSales()) {
            $removedIds = array_diff($existingIds, $submittedIds);

            if (! empty($removedIds)) {
                $event->tikets()->whereIn('id', $removedIds)->delete();
            }
        }

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        if ($event->hasSales()) {
            return back()->with('error', 'Event tidak bisa dihapus karena sudah ada penjualan tiket.');
        }

        if ($event->gambar && $event->gambar !== 'konser.jpg' && Storage::disk('public')->exists($event->gambar)) {
            Storage::disk('public')->delete($event->gambar);
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }

}
