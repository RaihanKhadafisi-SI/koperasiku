@extends('layouts.app')

@section('title', 'Transaksi Saya')
@section('page-title', 'Transaksi Saya')

@section('content')
@php
    $rp = fn ($angka) => 'Rp ' . number_format((float) $angka, 0, ',', '.');

    $warnaSimpanan = [
        'pending'       => 'warning',
        'menunggu'      => 'warning',
        'terverifikasi' => 'success',
        'verified'      => 'success',
        'ditolak'       => 'danger',
    ];

    $warnaPinjaman = [
        'diajukan'   => 'warning',
        'disetujui'  => 'info',
        'dicairkan'  => 'primary',
        'lunas'      => 'success',
        'ditolak'    => 'danger',
        'dibatalkan' => 'secondary',
    ];
@endphp

@if(! $anggota)
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle mr-1"></i>
        Akun Anda belum terhubung ke data anggota. Hubungi pengurus agar email akun
        <strong>{{ auth()->user()->email }}</strong> didaftarkan pada data anggota.
    </div>
@else
    <div class="card card-outline card-primary">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <small class="text-muted d-block">Nama</small>
                    <strong>{{ $anggota->nama }}</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">No. Anggota</small>
                    <strong>{{ $anggota->no_anggota }}</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Tanggal Bergabung</small>
                    <strong>{{ $anggota->tanggal_bergabung?->format('d/m/Y') }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== SIMPANAN ===== --}}
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Simpanan Saya</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode</th>
                        <th>Jenis</th>
                        <th class="text-right">Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($simpanan as $s)
                        <tr>
                            <td>{{ $s->tanggal_transaksi?->format('d/m/Y') }}</td>
                            <td>{{ $s->kode_transaksi }}</td>
                            <td>{{ ucfirst($s->jenis) }}</td>
                            <td class="text-right">{{ $rp($s->nominal) }}</td>
                            <td>
                                <span class="badge badge-{{ $warnaSimpanan[strtolower($s->status)] ?? 'secondary' }}">
                                    {{ ucfirst($s->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada data simpanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== PINJAMAN ===== --}}
    <div class="card card-outline card-warning">
        <div class="card-header">
            <h3 class="card-title">Pinjaman Saya</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>No.</th>
                        <th>Tujuan</th>
                        <th class="text-right">Diajukan</th>
                        <th class="text-right">Disetujui</th>
                        <th class="text-center">Tenor</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pinjaman as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->tujuan }}</td>
                            <td class="text-right">{{ $rp($p->jumlah_pengajuan) }}</td>
                            <td class="text-right">
                                {{ $p->jumlah_disetujui !== null ? $rp($p->jumlah_disetujui) : '-' }}
                            </td>
                            <td class="text-center">{{ $p->tenor_bulan }} bulan</td>
                            <td>
                                <span class="badge badge-{{ $warnaPinjaman[strtolower($p->status)] ?? 'secondary' }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data pinjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection