<?php

namespace App\Http\Controllers; // 🔥 INI YANG KURANG

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\User;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
{
    $tipe = $request->tipe ?? 'bulanan';
    $bulan = $request->bulan ?? now()->month;
    $tahun = $request->tahun ?? now()->year;
    $minggu = $request->minggu ?? 1;

    $query = Borrowing::with(['user', 'book']);

    // ================= BULANAN =================
    if ($tipe == 'bulanan') {

        $query->whereMonth('tanggal_pinjam', $bulan)
              ->whereYear('tanggal_pinjam', $tahun);
    }

    // ================= MINGGUAN =================
    else {

        // Tentukan tanggal awal bulan
        $startOfMonth = Carbon::create($tahun, $bulan, 1);

        // Hitung range minggu
        $startDate = $startOfMonth->copy()->addWeeks($minggu - 1)->startOfWeek();
        $endDate = $startDate->copy()->endOfWeek();

        $query->whereBetween('tanggal_pinjam', [$startDate, $endDate]);
    }

    $data = $query->get();

    $totalPeminjaman = $data->count();
    $totalDenda = $data->sum('denda');

    return view('admin.laporan.index', compact(
        'data',
        'tipe',
        'bulan',
        'tahun',
        'minggu',
        'totalPeminjaman',
        'totalDenda'
    ));
}
}