<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container-fluid">
        {{-- Baris 1: ringkasan utama --}}
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ number_format($totalAnggota, 0, ',', '.') }}</h3>
                        <p>Total Anggota</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</h3>
                        <p>Total Simpanan Terverifikasi</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ number_format($pinjamanBerjalan, 0, ',', '.') }}</h3>
                        <p>Pinjaman Berjalan (Rp {{ number_format($totalPinjamanBerjalan, 0, ',', '.') }})</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ number_format($angsuranLunas, 0, ',', '.') }}</h3>
                        <p>Angsuran Lunas (Rp {{ number_format($totalAngsuranDibayar, 0, ',', '.') }})</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-money-check-alt"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Baris 2: piutang dan keterlambatan --}}
        <div class="row">
            <div class="col-md-6">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>Rp {{ number_format($sisaPiutang, 0, ',', '.') }}</h3>
                        <p>Sisa Piutang (angsuran belum dibayar)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="small-box {{ $jumlahTerlambat > 0 ? 'bg-danger' : 'bg-success' }}">
                    <div class="inner">
                        <h3>{{ number_format($jumlahTerlambat, 0, ',', '.') }}</h3>
                        <p>Angsuran Terlambat</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>