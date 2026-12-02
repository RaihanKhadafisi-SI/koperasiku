@extends('layouts.app')

@section('title', 'Laporan Simpanan')
@section('page-title', 'Laporan Simpanan')

@section('content')
    {{-- Filter periode --}}
    <div class="card card-primary card-outline">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.simpanan') }}" class="form-inline">
                <label for="dari" class="mr-2">Dari</label>
                <input type="date" id="dari" name="dari"
                       value="{{ $dari->toDateString() }}"
                       class="form-control mr-3 @error('dari') is-invalid @enderror">

                <label for="sampai" class="mr-2">Sampai</label>
                <input type="date" id="sampai" name="sampai"
                       value="{{ $sampai->toDateString() }}"
                       class="form-control mr-3 @error('sampai') is-invalid @enderror">

                <button type="submit" class="btn btn-primary mr-2">
                    <i class="fas fa-filter mr-1"></i> Tampilkan
                </button>
                <a href="{{ route('laporan.simpanan') }}" class="btn btn-secondary mr-2">Reset</a>

                <a href="{{ route('laporan.simpanan', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString(), 'export' => 'pdf']) }}"
                   class="btn btn-danger mr-2">
                    <i class="fas fa-file-pdf mr-1"></i> PDF
                </a>
                <a href="{{ route('laporan.simpanan', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString(), 'export' => 'excel']) }}"
                   class="btn btn-success">
                    <i class="fas fa-file-excel mr-1"></i> Excel
                </a>
            </form>

            @error('sampai')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
            @error('dari')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row">
        <div class="col-md-4 col-sm-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</h3>
                    <p>Total Simpanan Terverifikasi</p>
                </div>
                <div class="icon"><i class="fas fa-wallet"></i></div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ number_format($simpanans->count(), 0, ',', '.') }}</h3>
                    <p>Jumlah Transaksi</p>
                </div>
                <div class="icon"><i class="fas fa-receipt"></i></div>
            </div>
        </div>

        <div class="col-md-4 col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Total per Jenis</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <tbody>
                            @forelse($totalPerJenis as $jenis => $total)
                                <tr>
                                    <td>{{ ucfirst($jenis) }}</td>
                                    <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center">Belum ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar transaksi --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Daftar Simpanan
                ({{ $dari->format('d/m/Y') }} s.d. {{ $sampai->format('d/m/Y') }})
            </h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 50px">No.</th>
                        <th>Tanggal</th>
                        <th>Kode Transaksi</th>
                        <th>Anggota</th>
                        <th>Jenis</th>
                        <th class="text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($simpanans as $simpanan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $simpanan->tanggal_transaksi->format('d/m/Y') }}</td>
                            <td>{{ $simpanan->kode_transaksi }}</td>
                            <td>{{ $simpanan->anggota->nama ?? '-' }}</td>
                            <td>{{ ucfirst($simpanan->jenis) }}</td>
                            <td class="text-right">
                                Rp {{ number_format($simpanan->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada simpanan terverifikasi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($simpanans->isNotEmpty())
                    <tfoot>
                        <tr class="font-weight-bold">
                            <td colspan="5" class="text-right">Total</td>
                            <td class="text-right">
                                Rp {{ number_format($totalSimpanan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection