<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

/**
 * Ekspor Excel generik: menggambar tabel dari sebuah view Blade.
 * Dipakai oleh laporan simpanan, pinjaman, dan angsuran.
 */
class LaporanExport implements FromView, ShouldAutoSize
{
    public function __construct(
        private string $namaView,
        private array $data,
    ) {
    }

    public function view(): View
    {
        return view($this->namaView, $this->data);
    }
}