@extends('layouts.laporan', ['title' => 'Rekap Keuntungan'])

@section('content')

<h1 class="text-center">Rekap Keuntungan</h1>

<p class="text-muted text-center">Tanggal Laporan: {{ now()->format('d/m/Y') }}</p>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>Jenis</th>
            <th>Periode</th>
            <th>Total Penjualan</th>
            <th>Total Modal</th>
            <th>Keuntungan/Kerugian</th>
            <th>Persentase</th>
        </tr>
    </thead>
    <tbody>
        {{-- Harian --}}
        <tr>
            <td>Harian</td>
            <td>{{ date('d/m/Y', strtotime($tanggal)) }}</td>
            <td class="text-right">Rp. {{ number_format($totalPenjualanHarian, 0, ',', '.') }}</td>
            <td class="text-right">Rp. {{ number_format($totalModalHarian, 0, ',', '.') }}</td>
            <td class="text-right {{ $keuntunganHarian >= 0 ? 'text-success' : 'text-danger' }}">
                Rp. {{ number_format(abs($keuntunganHarian), 0, ',', '.') }}
            </td>
            <td class="text-right {{ $keuntunganHarian >= 0 ? 'text-success' : 'text-danger' }}">
                {{ $totalModalHarian > 0 ? number_format(($keuntunganHarian / $totalModalHarian) * 100, 1) : 0 }}%
            </td>
        </tr>

        {{-- Bulanan --}}
        <tr>
            <td>Bulanan</td>
            <td>{{ $bulanNama }} {{ $tahun }}</td>
            <td class="text-right">Rp. {{ number_format($totalPenjualanBulanan, 0, ',', '.') }}</td>
            <td class="text-right">Rp. {{ number_format($totalModalBulanan, 0, ',', '.') }}</td>
            <td class="text-right {{ $keuntunganBulanan >= 0 ? 'text-success' : 'text-danger' }}">
                Rp. {{ number_format(abs($keuntunganBulanan), 0, ',', '.') }}
            </td>
            <td class="text-right {{ $keuntunganBulanan >= 0 ? 'text-success' : 'text-danger' }}">
                {{ $totalModalBulanan > 0 ? number_format(($keuntunganBulanan / $totalModalBulanan) * 100, 1) : 0 }}%
            </td>
        </tr>

        {{-- Tahunan --}}
        <tr>
            <td>Tahunan</td>
            <td>{{ $tahun }}</td>
            <td class="text-right">Rp. {{ number_format($totalPenjualanTahunan, 0, ',', '.') }}</td>
            <td class="text-right">Rp. {{ number_format($totalModalTahunan, 0, ',', '.') }}</td>
            <td class="text-right {{ $keuntunganTahunan >= 0 ? 'text-success' : 'text-danger' }}">
                Rp. {{ number_format(abs($keuntunganTahunan), 0, ',', '.') }}
            </td>
            <td class="text-right {{ $keuntunganTahunan >= 0 ? 'text-success' : 'text-danger' }}">
                {{ $totalModalTahunan > 0 ? number_format(($keuntunganTahunan / $totalModalTahunan) * 100, 1) : 0 }}%
            </td>
        </tr>
    </tbody>
    
</table>

@endsection