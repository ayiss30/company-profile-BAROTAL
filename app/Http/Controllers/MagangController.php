<?php

namespace App\Http\Controllers;

use App\Models\Magang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MagangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dataMagang = Magang::all();
        return view('magang.index', compact('dataMagang'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('magang.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'posisi' => 'required|string|max:255',
            'kualifikasi' => 'required|string',
            'job_desk' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Magang::create([
            'posisi' => $request->posisi,
            'kualifikasi' => json_encode(explode(',', $request->kualifikasi)),
            'job_desk' => json_encode(explode(',', $request->job_desk)),
            'lokasi' => $request->lokasi,
            'jurusan' => $request->jurusan,
        ]);

        return redirect()->route('magang.index')->with('success', 'Data magang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Magang  $magang
     * @return \Illuminate\Http\Response
     */
    public function show(Magang $magang)
    {
        // ...
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Magang  $magang
     * @return \Illuminate\Http\Response
     */
    public function edit(Magang $magang)
    {
        return view('magang.edit', compact('magang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Magang  $magang
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Magang $magang)
    {
        $validator = Validator::make($request->all(), [
            'posisi' => 'required|string|max:255',
            'kualifikasi' => 'required|string',
            'job_desk' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $magang->update([
            'posisi' => $request->posisi,
            'kualifikasi' => json_encode(explode(',', $request->kualifikasi)),
            'job_desk' => json_encode(explode(',', $request->job_desk)),
            'lokasi' => $request->lokasi,
            'jurusan' => $request->jurusan,
        ]);

        return redirect()->route('magang.index')->with('success', 'Data magang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Magang  $magang
     * @return \Illuminate\Http\Response
     */
    public function destroy(Magang $magang)
    {
        $magang->delete();
        return redirect()->route('magang.index')->with('success', 'Data magang berhasil dihapus.');
    }
}
