<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TeamController extends Controller
{
    /**
     * Menampilkan daftar data tim.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dataTeam = Team::all();
        return view('team.index', compact('dataTeam'));
    }

    /**
     * Menampilkan formulir untuk membuat data tim baru.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('team.create');
    }

    /**
     * Menyimpan data tim baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'divisi' => 'required|string|max:255',
            'job_desk' => 'nullable|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->route('team.create')
                             ->withErrors($validator)
                             ->withInput();
        }

        // Menggunakan disk 'public_uploads' untuk menyimpan gambar di public/uploads/team
        $gambarPath = $request->file('gambar')->store('team', 'public_uploads');

        Team::create([
            'nama' => $request->nama,
            'divisi' => $request->divisi,
            'job_desk' => $request->job_desk,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('team.index')->with('success', 'Data tim berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir untuk mengedit data tim.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function edit(Team $team)
    {
        return view('team.edit', compact('team'));
    }

    /**
     * Memperbarui data tim di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Team $team)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'divisi' => 'required|string|max:255',
            'job_desk' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->route('team.edit', $team->id)
                             ->withErrors($validator)
                             ->withInput();
        }
        
        $gambarPath = $team->gambar;
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama dari disk 'public_uploads'
            if ($team->gambar) {
                Storage::disk('public_uploads')->delete($team->gambar);
            }
            // Simpan gambar baru ke disk 'public_uploads'
            $gambarPath = $request->file('gambar')->store('team', 'public_uploads');
        }

        $team->update([
            'nama' => $request->nama,
            'divisi' => $request->divisi,
            'job_desk' => $request->job_desk,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('team.index')->with('success', 'Data tim berhasil diperbarui.');
    }

    /**
     * Menghapus data tim dari database.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function destroy(Team $team)
    {
        // Hapus gambar dari disk 'public_uploads'
        if ($team->gambar) {
            Storage::disk('public_uploads')->delete($team->gambar);
        }
        $team->delete();
        return redirect()->route('team.index')->with('success', 'Data tim berhasil dihapus.');
    }
}
