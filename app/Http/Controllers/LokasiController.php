<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lokasi;


class LokasiController extends Controller
{
    public function index(){
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();
        return view('pages.admin.lokasi.index', compact('lokasis'));
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
        ]);

        Lokasi::create([
            'nama_lokasi'=> $validated['nama_lokasi'],
            'aktif'=>'Y',
        ]);

        return redirect()
            ->route('admin.lokasi.index')
            ->with('Success', 'Lokasi berhasil ditambahkan!');
    }

    public function update(Request $request, Lokasi $lokasi){
        $validated = $request ->validate([
            'nama_lokasi' => 'required|string|max:255',
        ]);

       $lokasi->update([
            'nama_lokasi' => $validated['nama_lokasi'],
        ]);

        return redirect()
            ->route('admin.lokasi.index')
            ->with('Success', 'Lokasi berhasil diedit!');
    }

    public function destroy(Lokasi $lokasi){
        $lokasi->delete();

        return redirect()
            ->route('admin.lokasi.index')
            ->with('Success', 'Lokasi berhasil ditambahkan!');
    }

    public function show(Lokasi $lokasi){
        return view('pages.admin.lokasi.show', compact('lokasi'));
    }

    public function edit(Lokasi $lokasi){
        return view('pages.admin.lokasi.edit', compact('lokasi'));
    }
}
