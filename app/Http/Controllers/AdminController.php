<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Ambil semua laporan beserta data user
        $laporans = Laporan::with('user')->latest()->get();

        // Statistik laporan
        $totalLaporan = Laporan::count();
        $menunggu = Laporan::where('status', 'Menunggu')->count();
        $diproses = Laporan::where('status', 'Diproses')->count();
        $selesai = Laporan::where('status', 'Selesai')->count();

        // Kirim data ke view
        return view('admin.index', compact(
            'laporans',
            'totalLaporan',
            'menunggu',
            'diproses',
            'selesai'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai',
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->status = $request->status;
        $laporan->save();

        return redirect()
            ->route('admin.index')
            ->with('success', 'Status laporan berhasil diperbarui.');
    }
}