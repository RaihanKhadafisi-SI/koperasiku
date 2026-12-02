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
    <title>Laporan Simpanan</title>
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
    <h2>Laporan Simpanan KoperasiKu</h2>
    <p>Periode: {{ $dari->format('d/m/Y') }} s.d. {{ $sampai->format('d/m/Y') }} (simpanan terverifikasi)</p>

    <table>
        <thead>
            <tr>
                <th class="c">No.</th>
                <th>Tanggal</th>
                <th>Kode Transaksi</th>
                <th>Anggota</th>
                <th>Jenis</th>
                <th class="r">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($simpanans as $simpanan)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td>{{ $simpanan->tanggal_transaksi->format('d/m/Y') }}</td>
                    <td>{{ $simpanan->kode_transaksi }}</td>
                    <td>{{ $simpanan->anggota->nama ?? '-' }}</td>
                    <td>{{ ucfirst($simpanan->jenis) }}</td>
                    <td class="r">{{ $rp($simpanan->nominal) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="c">Tidak ada simpanan terverifikasi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if($simpanans->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="5" class="r">Total</td>
                    <td class="r">{{ $rp($totalSimpanan) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    @if($totalPerJenis->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Jenis Simpanan</th>
                    <th class="r">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($totalPerJenis as $jenis => $total)
                    <tr>
                        <td>{{ ucfirst($jenis) }}</td>
                        <td class="r">{{ $rp($total) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>