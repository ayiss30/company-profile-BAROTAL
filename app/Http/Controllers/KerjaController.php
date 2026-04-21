<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kerja;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class KerjaController extends Controller
{
    /**
     * Menampilkan daftar semua data kerja.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dataKerja = Kerja::all();
        return view('kerja.index', compact('dataKerja'));
    }

    /**
     * Menampilkan form untuk membuat data kerja baru.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('kerja.create');
    }

    /**
     * Menyimpan data kerja baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
        
            'posisi' => 'required|string|max:255',
            'kualifikasi' => 'required|string',
            'job_desk' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ]);

        // Simpan data ke database
        Kerja::create([
            
            'posisi' => $request->posisi,
            'kualifikasi' => json_encode(explode(',', $request->kualifikasi)),
            'job_desk' => json_encode(explode(',', $request->job_desk)),
            'lokasi' => $request->lokasi,
            'jurusan' => $request->jurusan,
        ]);

        return redirect()->route('kerja.index')->with('success', 'Data kerja berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail data kerja.
     *
     * @param  \App\Models\Kerja  $kerja
     * @return \Illuminate\Http\Response
     */
    public function show(Kerja $kerja)
    {
        return view('kerja.show', compact('kerja'));
    }

    /**
     * Menampilkan form untuk mengedit data kerja.
     *
     * @param  \App\Models\Kerja  $kerja
     * @return \Illuminate\Http\Response
     */
    public function edit(Kerja $kerja)
    {
        return view('kerja.edit', compact('kerja'));
    }

    /**
     * Memperbarui data kerja di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Kerja  $kerja
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Kerja $kerja)
    {
        // Validasi input
        $request->validate([
            
            'posisi' => 'required|string|max:255',
            'kualifikasi' => 'required|string',
            'job_desk' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ]);

        $gambarPath = $kerja->gambar;
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($kerja->gambar && Storage::disk('public')->exists($kerja->gambar)) {
                Storage::disk('public')->delete($kerja->gambar);
            }
            // Simpan gambar baru
            $gambarPath = $request->file('gambar')->store('kerja_images', 'public');
        }

        // Perbarui data
        $kerja->update([
            
            'posisi' => $request->posisi,
            'kualifikasi' => json_encode(explode(',', $request->kualifikasi)),
            'job_desk' => json_encode(explode(',', $request->job_desk)),
            'lokasi' => $request->lokasi,
            'jurusan' => $request->jurusan,
        ]);

        return redirect()->route('kerja.index')->with('success', 'Data kerja berhasil diperbarui!');
    }

    /**
     * Menghapus data kerja dari database.
     *
     * @param  \App\Models\Kerja  $kerja
     * @return \Illuminate\Http\Response
     */
    public function destroy(Kerja $kerja)
    {
    

        // Hapus data dari database
        $kerja->delete();

        return redirect()->route('kerja.index')->with('success', 'Data kerja berhasil dihapus!');
    }
}
