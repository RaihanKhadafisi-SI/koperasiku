<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class TransaksiSayaController extends Controller
{
    /**
     * Halaman "Transaksi Saya" untuk role user.
     * Data anggota dicocokkan lewat email akun yang sedang login,
     * sehingga user hanya bisa melihat miliknya sendiri.
     */
    public function index(Request $request)
    {
        $anggota = Anggota::where('email', $request->user()->email)->first();

        $simpanan = collect();
        $pinjaman = collect();

        if ($anggota) {
            $simpanan = $anggota->simpanan()
                ->orderByDesc('tanggal_transaksi')
                ->get();

            $pinjaman = $anggota->pinjaman()
                ->orderByDesc('id')
                ->get();
        }

        return view('transaksi-saya.index', compact('anggota', 'simpanan', 'pinjaman'));
    }
}