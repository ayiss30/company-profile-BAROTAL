<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portofolio;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class PortofolioController extends Controller
{
    /**
     * Menampilkan daftar semua data portofolio.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Variabel yang dikirim ke view diubah menjadi $portofolios
        $portofolios = Portofolio::all();
        return view('portofolio.index', compact('portofolios'));
    }                                                                                                                                                                                                                                                                                                                                                                                                                                                                               

    /**
     * Menampilkan form untuk membuat data portofolio baru.
     *                                                    
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('portofolio.create');
    }

    /**
     * Menyimpan data portofolio baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $gambarPath = $request->file('gambar')->store('portofolio', 'public_uploads');
        
        // Simpan data ke database
        Portofolio::create([
            'gambar' => $gambarPath,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('portofolio.index')->with('success', 'Data portofolio berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail data portofolio.
     *
     * @param  \App\Models\Portofolio  $portofolio
     * @return \Illuminate\Http\Response
     */
    public function show(Portofolio $portofolio)
    {
        return view('portofolio.show', compact('portofolio'));
    }

    /**
     * Menampilkan form untuk mengedit data portofolio.
     *
     * @param  \App\Models\Portofolio  $portofolio
     * @return \Illuminate\Http\Response
     */
    public function edit(Portofolio $portofolio)
    {
        return view('portofolio.edit', compact('portofolio'));
    }

    /**
     * Memperbarui data portofolio di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Portofolio  $portofolio
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Portofolio $portofolio)
    {
        // Validasi input
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $gambarPath = $team->gambar;
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama dari disk 'public_uploads'
            if ($team->gambar) {
                Storage::disk('public_uploads')->delete($team->gambar);
            }
            // Simpan gambar baru ke disk 'public_uploads'
            $gambarPath = $request->file('gambar')->store('team', 'public_uploads');
        }
        // Perbarui data
        $portofolio->update([
            'gambar' => $gambarPath,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('portofolio.index')->with('success', 'Data portofolio berhasil diperbarui!');
    }

    /**
     * Menghapus data portofolio dari database.
     *
     * @param  \App\Models\Portofolio  $portofolio
     * @return \Illuminate\Http\Response
     */
    public function destroy(Portofolio $portofolio)
    {
        if ($portofolio->gambar) {
            Storage::disk('public')->delete($portofolio->gambar);
        }

        // Hapus data dari database
        $portofolio->delete();

        return redirect()->route('portofolio.index')->with('success', 'Data portofolio berhasil dihapus!');
    }
}
