<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::all();
        return view('laporan.index', compact('laporans'));
    }

    public function create()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required',
            'deskripsi'  => 'required',
            'tanggal'    => 'required',
            'lokasi'     => 'required',
            'latitude'   => 'nullable',
            'longitude'  => 'nullable',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;

        // Simpan file foto jika ada
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('laporan', 'public');
        }

        Laporan::create([
            'user_id'   => auth()->id() ?? 1,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal'   => $request->tanggal,
            'lokasi'    => $request->lokasi,
            'latitude'  => $request->latitude,
            'longitude' => $request->longitude,
            'foto'      => $path,
            'status'    => 'Menunggu',
        ]);

        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $laporan = Laporan::findOrFail($id);
        return view('laporan.edit', compact('laporan'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul'      => 'required',
            'deskripsi'  => 'required',
            'tanggal'    => 'required',
            'lokasi'     => 'required',
            'latitude'   => 'nullable',
            'longitude'  => 'nullable',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $laporan = Laporan::findOrFail($id);

        $path = $laporan->foto;

        // Jika user mengunggah foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($laporan->foto && Storage::disk('public')->exists($laporan->foto)) {
                Storage::disk('public')->delete($laporan->foto);
            }

            // Simpan foto baru
            $path = $request->file('foto')->store('laporan', 'public');
        }

        $laporan->update([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal'   => $request->tanggal,
            'lokasi'    => $request->lokasi,
            'latitude'  => $request->latitude,
            'longitude' => $request->longitude,
            'foto'      => $path,
        ]);

        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $laporan = Laporan::findOrFail($id);

        // Hapus file foto jika ada
        if ($laporan->foto && Storage::disk('public')->exists($laporan->foto)) {
            Storage::disk('public')->delete($laporan->foto);
        }

        $laporan->delete();

        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}