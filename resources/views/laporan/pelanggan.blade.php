@extends('layouts.laporan', ['title' => 'Laporan Per Pelanggan'])

@section('content')

<h1 class="text-center">Laporan Penjualan Per Pelanggan</h1>

<p>Nama Pelanggan: {{ $pelanggan->nama }}</p>
<p>
    @if(request()->tanggal)
        Tanggal Laporan: {{ \Carbon\Carbon::parse(request()->tanggal)->format('d/m/Y') }}
    @else
        Semua Transaksi
    @endif
</p>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($penjualan as $key => $p)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
            <td>{{ $p->nama_kasir }}</td>
            <td>{{ number_format($p->total, 0, ',', '.') }}</td>
            <td>{{ ucfirst($p->status) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4">Total Transaksi Selesai</th>
            <th>{{ number_format($totalSelesai, 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>
@endsection
