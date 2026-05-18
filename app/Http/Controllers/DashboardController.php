<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Hitung statistik laporan milik user yang sedang login
        $totalLaporan = Laporan::where('user_id', $user->id)->count();
        $menunggu = Laporan::where('user_id', $user->id)
            ->where('status', 'Menunggu')
            ->count();

        $diproses = Laporan::where('user_id', $user->id)
            ->where('status', 'Diproses')
            ->count();

        $selesai = Laporan::where('user_id', $user->id)
            ->where('status', 'Selesai')
            ->count();

        return view('dashboard.index', compact(
            'totalLaporan',
            'menunggu',
            'diproses',
            'selesai'
        ));
    }
}