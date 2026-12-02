@extends('layouts.app')

@section('title', 'Laporan Angsuran')
@section('page-title', 'Laporan Angsuran')

@section('content')
    {{-- Filter periode (berdasarkan tanggal jatuh tempo) dan status --}}
    <div class="card card-primary card-outline">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.angsuran') }}" class="form-inline">
                <label for="dari" class="mr-2">Jatuh tempo dari</label>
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
                    <option value="lunas" @selected($statusDipilih === 'lunas')>Lunas</option>
                    <option value="belum_bayar" @selected($statusDipilih === 'belum_bayar')>Belum bayar</option>
                </select>

                <button type="submit" class="btn btn-primary mr-2">
                    <i class="fas fa-filter mr-1"></i> Tampilkan
                </button>
                <a href="{{ route('laporan.angsuran') }}" class="btn btn-secondary mr-2">Reset</a>

                <a href="{{ route('laporan.angsuran', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString(), 'status' => $statusDipilih, 'export' => 'pdf']) }}"
                   class="btn btn-danger mr-2">
                    <i class="fas fa-file-pdf mr-1"></i> PDF
                </a>
                <a href="{{ route('laporan.angsuran', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString(), 'status' => $statusDipilih, 'export' => 'excel']) }}"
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
        <div class="col-md-3 col-sm-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</h3>
                    <p>Total Tagihan</p>
                </div>
                <div class="icon"><i class="fas fa-file-invoice-dollar"></i></div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Rp {{ number_format($totalLunas, 0, ',', '.') }}</h3>
                    <p>Sudah Dibayar</p>
                </div>
                <div class="icon"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>Rp {{ number_format($totalBelumBayar, 0, ',', '.') }}</h3>
                    <p>Belum Dibayar</p>
                </div>
                <div class="icon"><i class="fas fa-hourglass-half"></i></div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="small-box {{ $jumlahTerlambat > 0 ? 'bg-danger' : 'bg-success' }}">
                <div class="inner">
                    <h3>{{ number_format($jumlahTerlambat, 0, ',', '.') }}</h3>
                    <p>Angsuran Terlambat</p>
                </div>
                <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
            </div>
        </div>
    </div>

    {{-- Daftar angsuran --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Daftar Angsuran
                (jatuh tempo {{ $dari->format('d/m/Y') }} s.d. {{ $sampai->format('d/m/Y') }})
            </h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 50px">No.</th>
                        <th>Anggota</th>
                        <th class="text-center">Angsuran ke</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-right">Pokok</th>
                        <th class="text-right">Bunga</th>
                        <th class="text-right">Total Tagihan</th>
                        <th>Status</th>
                        <th>Tanggal Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($angsurans as $angsuran)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $angsuran->pinjaman->anggota->nama ?? '-' }}</td>
                            <td class="text-center">{{ $angsuran->angsuran_ke }}</td>
                            <td>{{ $angsuran->jatuh_tempo->format('d/m/Y') }}</td>
                            <td class="text-right">
                                Rp {{ number_format($angsuran->pokok, 0, ',', '.') }}
                            </td>
                            <td class="text-right">
                                Rp {{ number_format($angsuran->bunga, 0, ',', '.') }}
                            </td>
                            <td class="text-right">
                                Rp {{ number_format($angsuran->total_tagihan, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($angsuran->status === 'lunas')
                                    <span class="badge badge-success">Lunas</span>
                                @elseif($angsuran->isTerlambat())
                                    <span class="badge badge-danger">Terlambat</span>
                                @else
                                    <span class="badge badge-warning">Belum bayar</span>
                                @endif
                            </td>
                            <td>
                                {{ $angsuran->tanggal_bayar ? $angsuran->tanggal_bayar->format('d/m/Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Tidak ada angsuran yang jatuh tempo pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($angsurans->isNotEmpty())
                    <tfoot>
                        <tr class="font-weight-bold">
                            <td colspan="6" class="text-right">Total</td>
                            <td class="text-right">
                                Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection