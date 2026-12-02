@php
    $pdf = ($mode ?? 'pdf') === 'pdf';
    $rp = fn ($angka) => $pdf
        ? 'Rp ' . number_format((float) $angka, 0, ',', '.')
        : (float) $angka;

    $namaStatus = [
        'lunas' => 'Lunas',
        'belum_bayar' => 'Belum bayar',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Angsuran</title>
    @if($pdf)
        <style>
            body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
            h2 { margin: 0 0 4px; }
            p { margin: 0 0 10px; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
            th, td { border: 1px solid #444; padding: 4px 6px; }
            th { background: #e9ecef; }
            .r { text-align: right; }
            .c { text-align: center; }
            tfoot td { font-weight: bold; }
        </style>
    @endif
</head>
<body>
    <h2>Laporan Angsuran KoperasiKu</h2>
    <p>
        Jatuh tempo: {{ $dari->format('d/m/Y') }} s.d. {{ $sampai->format('d/m/Y') }}
        | Status: {{ $statusDipilih ? ($namaStatus[$statusDipilih] ?? ucfirst($statusDipilih)) : 'Semua status' }}
    </p>

    <table>
        <thead>
            <tr>
                <th class="c">No.</th>
                <th>Anggota</th>
                <th class="c">Angsuran ke</th>
                <th>Jatuh Tempo</th>
                <th class="r">Pokok</th>
                <th class="r">Bunga</th>
                <th class="r">Total Tagihan</th>
                <th>Status</th>
                <th>Tanggal Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($angsurans as $angsuran)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td>{{ $angsuran->pinjaman->anggota->nama ?? '-' }}</td>
                    <td class="c">{{ $angsuran->angsuran_ke }}</td>
                    <td>{{ $angsuran->jatuh_tempo->format('d/m/Y') }}</td>
                    <td class="r">{{ $rp($angsuran->pokok) }}</td>
                    <td class="r">{{ $rp($angsuran->bunga) }}</td>
                    <td class="r">{{ $rp($angsuran->total_tagihan) }}</td>
                    <td>
                        @if($angsuran->status === 'lunas')
                            Lunas
                        @elseif($angsuran->isTerlambat())
                            Terlambat
                        @else
                            Belum bayar
                        @endif
                    </td>
                    <td>{{ $angsuran->tanggal_bayar ? $angsuran->tanggal_bayar->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="c">Tidak ada angsuran yang jatuh tempo pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if($angsurans->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="6" class="r">Total Tagihan</td>
                    <td class="r">{{ $rp($totalTagihan) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        @endif
    </table>

    <table style="width: 60%;">
        <thead>
            <tr>
                <th>Ringkasan</th>
                <th class="r">Nilai</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Sudah Dibayar</td>
                <td class="r">{{ $rp($totalLunas) }}</td>
            </tr>
            <tr>
                <td>Belum Dibayar</td>
                <td class="r">{{ $rp($totalBelumBayar) }}</td>
            </tr>
            <tr>
                <td>Angsuran Terlambat</td>
                <td class="r">{{ $jumlahTerlambat }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>