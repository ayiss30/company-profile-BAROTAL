<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prakerin;
use Illuminate\Support\Facades\Validator;

class PrakerinController extends Controller
{
    /**
     * Menampilkan daftar semua data prakerin.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dataPrakerin = Prakerin::all();
        return view('prakerin.index', compact('dataPrakerin'));
    }

    /**
     * Menampilkan form untuk membuat data prakerin baru.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('prakerin.create');
    }

    /**
     * Menyimpan data prakerin baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'posisi' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ]);

        // Simpan data ke database
        Prakerin::create([
            'posisi' => $request->posisi,
            'lokasi' => $request->lokasi,
            'jurusan' => $request->jurusan,
        ]);

        return redirect()->route('prakerin.index')->with('success', 'Data prakerin berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail data prakerin.
     *
     * @param  \App\Models\Prakerin  $prakerin
     * @return \Illuminate\Http\Response
     */
    public function show(Prakerin $prakerin)
    {
        return view('prakerin.show', compact('prakerin'));
    }

    /**
     * Menampilkan form untuk mengedit data prakerin.
     *
     * @param  \App\Models\Prakerin  $prakerin
     * @return \Illuminate\Http\Response
     */
    public function edit(Prakerin $prakerin)
    {
        return view('prakerin.edit', compact('prakerin'));
    }

    /**
     * Memperbarui data prakerin di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Prakerin  $prakerin
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Prakerin $prakerin)
    {
        // Validasi input
        $request->validate([
            'posisi' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ]);

        // Perbarui data
        $prakerin->update([
            'posisi' => $request->posisi,
            'lokasi' => $request->lokasi,
            'jurusan' => $request->jurusan,
        ]);

        return redirect()->route('prakerin.index')->with('success', 'Data prakerin berhasil diperbarui!');
    }

    /**
     * Menghapus data prakerin dari database.
     *
     * @param  \App\Models\Prakerin  $prakerin
     * @return \Illuminate\Http\Response
     */
    public function destroy(Prakerin $prakerin)
    {
        // Hapus data dari database
        $prakerin->delete();

        return redirect()->route('prakerin.index')->with('success', 'Data prakerin berhasil dihapus!');
    }
}
