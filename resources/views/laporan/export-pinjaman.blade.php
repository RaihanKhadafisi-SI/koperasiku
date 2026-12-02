@php
    $pdf = ($mode ?? 'pdf') === 'pdf';
    $rp = fn ($angka) => $pdf
        ? 'Rp ' . number_format((float) $angka, 0, ',', '.')
        : (float) $angka;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pinjaman</title>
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
    <h2>Laporan Pinjaman KoperasiKu</h2>
    <p>
        Periode pengajuan: {{ $dari->format('d/m/Y') }} s.d. {{ $sampai->format('d/m/Y') }}
        | Status: {{ $statusDipilih ? ucfirst($statusDipilih) : 'Semua status' }}
    </p>

    <table>
        <thead>
            <tr>
                <th class="c">No.</th>
                <th>Tanggal Pengajuan</th>
                <th>Anggota</th>
                <th class="r">Diajukan</th>
                <th class="r">Disetujui</th>
                <th class="c">Bunga</th>
                <th class="c">Tenor</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pinjamans as $pinjaman)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td>{{ $pinjaman->created_at->format('d/m/Y') }}</td>
                    <td>{{ $pinjaman->anggota->nama ?? '-' }}</td>
                    <td class="r">{{ $rp($pinjaman->jumlah_pengajuan) }}</td>
                    <td class="r">
                        @if($pinjaman->jumlah_disetujui !== null)
                            {{ $rp($pinjaman->jumlah_disetujui) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="c">
                        {{ rtrim(rtrim(number_format($pinjaman->bunga_persen, 2, ',', '.'), '0'), ',') }}%
                    </td>
                    <td class="c">{{ $pinjaman->tenor_bulan }} bln</td>
                    <td>{{ ucfirst($pinjaman->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="c">Tidak ada pinjaman pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if($pinjamans->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="3" class="r">Total</td>
                    <td class="r">{{ $rp($totalPengajuan) }}</td>
                    <td class="r">{{ $rp($totalDisetujui) }}</td>
                    <td colspan="3"></td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>