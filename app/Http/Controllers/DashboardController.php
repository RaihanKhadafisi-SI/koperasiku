<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Models\Simpanan;

class DashboardController extends Controller
{
    public function index()
    {
        // Total anggota
        $totalAnggota = Anggota::count();

        // Total simpanan yang sudah terverifikasi
        $totalSimpanan = Simpanan::where('status', 'terverifikasi')->sum('nominal');

        // Pinjaman yang sedang berjalan (sudah dicairkan, belum lunas)
        $pinjamanBerjalan = Pinjaman::where('status', 'dicairkan')->count();
        $totalPinjamanBerjalan = Pinjaman::where('status', 'dicairkan')
            ->sum('jumlah_disetujui');

        // Angsuran yang sudah lunas
        $angsuranLunas = Angsuran::where('status', 'lunas')->count();
        $totalAngsuranDibayar = Angsuran::where('status', 'lunas')->sum('total_tagihan');

        // Piutang dan angsuran terlambat
        $sisaPiutang = Angsuran::where('status', 'belum_bayar')->sum('total_tagihan');
        $jumlahTerlambat = Angsuran::where('status', 'belum_bayar')
            ->whereDate('jatuh_tempo', '<', today())
            ->count();

        return view('dashboard', compact(
            'totalAnggota',
            'totalSimpanan',
            'pinjamanBerjalan',
            'totalPinjamanBerjalan',
            'angsuranLunas',
            'totalAngsuranDibayar',
            'sisaPiutang',
            'jumlahTerlambat'
        ));
    }
}