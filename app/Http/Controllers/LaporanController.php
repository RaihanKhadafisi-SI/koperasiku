<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Models\Angsuran;
use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal "sampai" tidak boleh sebelum tanggal "dari".',
        ]);

        // Default: awal tahun ini sampai hari ini
        $dari = $request->filled('dari')
            ? Carbon::parse($request->dari)->startOfDay()
            : now()->startOfYear();

        $sampai = $request->filled('sampai')
            ? Carbon::parse($request->sampai)->endOfDay()
            : now()->endOfDay();

        $tglDari = $dari->toDateString();
        $tglSampai = $sampai->toDateString();

        // 1. Simpanan terverifikasi per jenis (berdasarkan tanggal transaksi)
        $simpananPerJenis = Simpanan::select(
                'jenis',
                DB::raw('COUNT(*) as jumlah'),
                DB::raw('SUM(nominal) as total')
            )
            ->where('status', 'terverifikasi')
            ->whereBetween('tanggal_transaksi', [$tglDari, $tglSampai])
            ->groupBy('jenis')
            ->get()
            ->keyBy('jenis');

        // 2. Pinjaman per status (berdasarkan tanggal pengajuan)
        $pinjamanPerStatus = Pinjaman::select(
                'status',
                DB::raw('COUNT(*) as jumlah'),
                DB::raw('SUM(jumlah_pengajuan) as total_pengajuan'),
                DB::raw('SUM(COALESCE(jumlah_disetujui, 0)) as total_disetujui')
            )
            ->whereBetween('created_at', [$dari, $sampai])
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // 3. Angsuran yang dibayar pada periode ini
        $angsuranDibayar = Angsuran::where('status', 'lunas')
            ->whereBetween('tanggal_bayar', [$tglDari, $tglSampai])
            ->selectRaw('COUNT(*) as jumlah,
                         COALESCE(SUM(pokok), 0) as pokok,
                         COALESCE(SUM(bunga), 0) as bunga,
                         COALESCE(SUM(total_tagihan), 0) as total')
            ->first();

        // 4. Piutang saat ini (tidak terpengaruh filter tanggal)
        $sisaPiutang = Angsuran::where('status', 'belum_bayar')->sum('total_tagihan');
        $jumlahTerlambat = Angsuran::where('status', 'belum_bayar')
            ->whereDate('jatuh_tempo', '<', today())
            ->count();

        // 5. Rekap per anggota
        $anggotas = Anggota::withSum(
                ['simpanan as total_simpanan' => fn ($q) => $q
                    ->where('status', 'terverifikasi')
                    ->whereBetween('tanggal_transaksi', [$tglDari, $tglSampai])],
                'nominal'
            )
            ->withSum(
                ['pinjaman as total_pinjaman' => fn ($q) => $q
                    ->whereIn('status', ['dicairkan', 'lunas'])
                    ->whereBetween('created_at', [$dari, $sampai])],
                'jumlah_disetujui'
            )
            ->orderBy('nama')
            ->get();

        $totalSimpanan = $simpananPerJenis->sum('total');

        // Pinjaman yang sudah dicairkan = status dicairkan + lunas
        $totalPinjamanCair = $pinjamanPerStatus
            ->filter(fn ($baris) => in_array($baris->status, ['dicairkan', 'lunas'], true))
            ->sum('total_disetujui');

        $data = compact(
            'dari',
            'sampai',
            'simpananPerJenis',
            'pinjamanPerStatus',
            'angsuranDibayar',
            'sisaPiutang',
            'jumlahTerlambat',
            'anggotas',
            'totalSimpanan',
            'totalPinjamanCair'
        );

        if ($request->filled('export')) {
            return $this->ekspor($request, 'ringkasan', $data);
        }

        return view('laporan.index', $data);
    }

    /**
     * Laporan Simpanan: daftar transaksi simpanan terverifikasi pada periode.
     */
    public function simpanan(Request $request)
    {
        [$dari, $sampai] = $this->rentangTanggal($request);

        $simpanans = Simpanan::with('anggota')
            ->where('status', 'terverifikasi')
            ->whereBetween('tanggal_transaksi', [$dari->toDateString(), $sampai->toDateString()])
            ->orderBy('tanggal_transaksi')
            ->orderBy('id')
            ->get();

        $totalPerJenis = $simpanans
            ->groupBy('jenis')
            ->map(fn ($kelompok) => $kelompok->sum('nominal'));

        $totalSimpanan = $simpanans->sum('nominal');

        $data = compact(
            'dari',
            'sampai',
            'simpanans',
            'totalPerJenis',
            'totalSimpanan'
        );

        if ($request->filled('export')) {
            return $this->ekspor($request, 'simpanan', $data);
        }

        return view('laporan.simpanan', $data);
    }

    /**
     * Laporan Pinjaman: daftar pinjaman berdasarkan tanggal pengajuan.
     */
    public function pinjaman(Request $request)
    {
        [$dari, $sampai] = $this->rentangTanggal($request);

        $statusDipilih = $request->input('status');

        $pinjamans = Pinjaman::with('anggota')
            ->whereBetween('created_at', [$dari, $sampai])
            ->when($statusDipilih, fn ($q) => $q->where('status', $statusDipilih))
            ->orderBy('created_at')
            ->get();

        $daftarStatus = Pinjaman::select('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');

        $totalPengajuan = $pinjamans->sum('jumlah_pengajuan');
        $totalDisetujui = $pinjamans->sum('jumlah_disetujui');

        $data = compact(
            'dari',
            'sampai',
            'pinjamans',
            'daftarStatus',
            'statusDipilih',
            'totalPengajuan',
            'totalDisetujui'
        );

        if ($request->filled('export')) {
            return $this->ekspor($request, 'pinjaman', $data);
        }

        return view('laporan.pinjaman', $data);
    }

    /**
     * Laporan Angsuran: daftar angsuran berdasarkan tanggal jatuh tempo.
     */
    public function angsuran(Request $request)
    {
        [$dari, $sampai] = $this->rentangTanggal($request);

        $statusDipilih = $request->input('status');

        $angsurans = Angsuran::with('pinjaman.anggota')
            ->whereBetween('jatuh_tempo', [$dari->toDateString(), $sampai->toDateString()])
            ->when($statusDipilih, fn ($q) => $q->where('status', $statusDipilih))
            ->orderBy('jatuh_tempo')
            ->orderBy('pinjaman_id')
            ->orderBy('angsuran_ke')
            ->get();

        $totalTagihan = $angsurans->sum('total_tagihan');
        $totalLunas = $angsurans->where('status', 'lunas')->sum('total_tagihan');
        $totalBelumBayar = $angsurans->where('status', 'belum_bayar')->sum('total_tagihan');
        $jumlahTerlambat = $angsurans->filter(fn ($a) => $a->isTerlambat())->count();

        $data = compact(
            'dari',
            'sampai',
            'angsurans',
            'statusDipilih',
            'totalTagihan',
            'totalLunas',
            'totalBelumBayar',
            'jumlahTerlambat'
        );

        if ($request->filled('export')) {
            return $this->ekspor($request, 'angsuran', $data);
        }

        return view('laporan.angsuran', $data);
    }

    /**
     * Mengunduh laporan sebagai PDF atau Excel.
     * Memakai data yang sama persis dengan halaman laporan.
     */
    private function ekspor(Request $request, string $nama, array $data)
    {
        $format = $request->query('export');
        $namaFile = 'laporan-'.$nama.'-'.now()->format('Ymd-His');
        $namaView = 'laporan.export-'.$nama;

        if ($format === 'pdf') {
            $orientasi = in_array($nama, ['pinjaman', 'angsuran'], true)
                ? 'landscape'
                : 'portrait';

            return Pdf::loadView($namaView, $data + ['mode' => 'pdf'])
                ->setPaper('a4', $orientasi)
                ->download($namaFile.'.pdf');
        }

        if ($format === 'excel') {
            return Excel::download(
                new LaporanExport($namaView, $data + ['mode' => 'excel']),
                $namaFile.'.xlsx'
            );
        }

        abort(404);
    }

    /**
     * Membaca filter tanggal dari request.
     * Default: awal tahun ini sampai hari ini.
     */
    private function rentangTanggal(Request $request): array
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal "sampai" tidak boleh sebelum tanggal "dari".',
        ]);

        $dari = $request->filled('dari')
            ? Carbon::parse($request->dari)->startOfDay()
            : now()->startOfYear();

        $sampai = $request->filled('sampai')
            ? Carbon::parse($request->sampai)->endOfDay()
            : now()->endOfDay();

        return [$dari, $sampai];
    }
}