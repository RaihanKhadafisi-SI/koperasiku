@extends('layouts.app')

@section('title', 'Laporan Pinjaman')
@section('page-title', 'Laporan Pinjaman')

@section('content')
    {{-- Filter periode dan status --}}
    <div class="card card-primary card-outline">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.pinjaman') }}" class="form-inline">
                <label for="dari" class="mr-2">Dari</label>
                <input type="date" id="dari" name="dari"
                       value="{{ $dari->toDateString() }}"
                       class="form-control mr-3 @error('dari') is-invalid @enderror">

                <label for="sampai" class="mr-2">Sampai</label>
                <input type="date" id="sampai" name="sampai"
                       value="{{ $sampai->toDateString() }}"
                       class="form-control mr-3 @error('sampai') is-invalid @enderror">

                <label for="status" class="mr-2">Status</label>
                <select id="status" name="status" class="form-control mr-3">
                    <option value="">Semua status</option>
                    @foreach($daftarStatus as $status)
                        <option value="{{ $status }}" @selected($statusDipilih === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary mr-2">
                    <i class="fas fa-filter mr-1"></i> Tampilkan
                </button>
                <a href="{{ route('laporan.pinjaman') }}" class="btn btn-secondary mr-2">Reset</a>

                <a href="{{ route('laporan.pinjaman', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString(), 'status' => $statusDipilih, 'export' => 'pdf']) }}"
                   class="btn btn-danger mr-2">
                    <i class="fas fa-file-pdf mr-1"></i> PDF
                </a>
                <a href="{{ route('laporan.pinjaman', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString(), 'status' => $statusDipilih, 'export' => 'excel']) }}"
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
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ number_format($pinjamans->count(), 0, ',', '.') }}</h3>
                    <p>Jumlah Pinjaman</p>
                </div>
                <div class="icon"><i class="fas fa-file-signature"></i></div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>Rp {{ number_format($totalPengajuan, 0, ',', '.') }}</h3>
                    <p>Total Diajukan</p>
                </div>
                <div class="icon"><i class="fas fa-hand-holding-usd"></i></div>
            </div>
        </div>

        <div class="col-md-4 col-sm-12">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Rp {{ number_format($totalDisetujui, 0, ',', '.') }}</h3>
                    <p>Total Disetujui</p>
                </div>
                <div class="icon"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
    </div>

    {{-- Daftar pinjaman --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Daftar Pinjaman
                ({{ $dari->format('d/m/Y') }} s.d. {{ $sampai->format('d/m/Y') }})
            </h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 50px">No.</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Anggota</th>
                        <th class="text-right">Diajukan</th>
                        <th class="text-right">Disetujui</th>
                        <th class="text-center">Bunga</th>
                        <th class="text-center">Tenor</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pinjamans as $pinjaman)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pinjaman->created_at->format('d/m/Y') }}</td>
                            <td>{{ $pinjaman->anggota->nama ?? '-' }}</td>
                            <td class="text-right">
                                Rp {{ number_format($pinjaman->jumlah_pengajuan, 0, ',', '.') }}
                            </td>
                            <td class="text-right">
                                @if($pinjaman->jumlah_disetujui !== null)
                                    Rp {{ number_format($pinjaman->jumlah_disetujui, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                {{ rtrim(rtrim(number_format($pinjaman->bunga_persen, 2, ',', '.'), '0'), ',') }}%
                            </td>
                            <td class="text-center">{{ $pinjaman->tenor_bulan }} bln</td>
                            <td><span class="badge badge-secondary">{{ ucfirst($pinjaman->status) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Tidak ada pinjaman pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($pinjamans->isNotEmpty())
                    <tfoot>
                        <tr class="font-weight-bold">
                            <td colspan="3" class="text-right">Total</td>
                            <td class="text-right">
                                Rp {{ number_format($totalPengajuan, 0, ',', '.') }}
                            </td>
                            <td class="text-right">
                                Rp {{ number_format($totalDisetujui, 0, ',', '.') }}
                            </td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection