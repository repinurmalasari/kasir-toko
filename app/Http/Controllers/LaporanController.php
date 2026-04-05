<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\penjualan;
use DB;

class LaporanController extends Controller
{
    public function index()
    {
        $pelanggans = \App\Models\Pelanggan::all();
        return view('laporan.form', compact('pelanggans'));
    }

    public function harian(Request $request)
    {
        $penjualan = Penjualan::join('users', 'users.id', 'penjualans.user_id')
            ->leftJoin('pelanggans', 'pelanggans.id', 'penjualans.pelanggan_id')
            ->whereDate('tanggal', $request->tanggal)
            ->select('penjualans.*', 'pelanggans.nama as nama_pelanggan', 'users.nama as nama_kasir')
            ->orderBy('id')
            ->get();

        $totalSelesai = Penjualan::whereDate('tanggal', $request->tanggal)
        ->where('status', 'Selesai')
        ->sum('total');

        return view('laporan.harian', [
            'penjualan' => $penjualan,
            'totalSelesai' => $totalSelesai
        ]);
    }

    public function bulanan(Request $request)
    {
        $penjualan = Penjualan::select(
            DB::raw('COUNT(id) as jumlah_transaksi'),
            DB::raw('SUM(total) as jumlah_total'),
            DB::raw("DATE_FORMAT(tanggal, '%d/%m/%Y') tgl")
        )
            ->whereMonth('tanggal', $request->bulan)
            ->whereYear('tanggal', $request->tahun)
            ->groupBy('tgl')
            ->get();

        $nama_bulan = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $bulan = isset($nama_bulan[$request->bulan - 1]) ? $nama_bulan[$request->bulan - 1] : null;

        return view('laporan.bulanan', [
            'penjualan' => $penjualan,
            'bulan' => $bulan
        ]);
    }

    public function rekapKeuntungan(Request $request)
{
    $tanggal = $request->tanggal ?? date('Y-m-d');
    $bulan = date('m', strtotime($tanggal));
    $tahun = date('Y', strtotime($tanggal));

    // Harian
    $harian = Penjualan::with('detilPenjualan')->whereDate('tanggal', $tanggal)->where('status', 'selesai')->get();
    $totalPenjualanHarian = $harian->sum('total');
    $totalModalHarian = $harian->sum(function($penjualan) {
        return $penjualan->detilPenjualan->sum(function($detail) {
            return $detail->jumlah * $detail->harga_produk;
        });
    });
    $keuntunganHarian = $totalPenjualanHarian - $totalModalHarian;

    // Bulanan
    $bulanan = Penjualan::with('detilPenjualan')->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'selesai')->get();
    $totalPenjualanBulanan = $bulanan->sum('total');
    $totalModalBulanan = $bulanan->sum(function($penjualan) {
        return $penjualan->detilPenjualan->sum(function($detail) {
            return $detail->jumlah * $detail->harga_produk;
        });
    });
    $keuntunganBulanan = $totalPenjualanBulanan - $totalModalBulanan;

    // Tahunan
    $tahunan = Penjualan::with('detilPenjualan')->whereYear('tanggal', $tahun)->where('status', 'selesai')->get();
    $totalPenjualanTahunan = $tahunan->sum('total');
    $totalModalTahunan = $tahunan->sum(function($penjualan) {
        return $penjualan->detilPenjualan->sum(function($detail) {
            return $detail->jumlah * $detail->harga_produk;
        });
    });
    $keuntunganTahunan = $totalPenjualanTahunan - $totalModalTahunan;

    $bulanNama = \Carbon\Carbon::create()->month($bulan)->locale('id')->monthName;

    return view('laporan.rekapkeuntungan', compact(
        'tanggal',
        'bulanNama',
        'tahun',
        'totalPenjualanHarian',
        'totalModalHarian',
        'keuntunganHarian',
        'totalPenjualanBulanan',
        'totalModalBulanan',
        'keuntunganBulanan',
        'totalPenjualanTahunan',
        'totalModalTahunan',
        'keuntunganTahunan'
    ));
}

public function pelanggan(Request $request)
{
    $query = Penjualan::join('users', 'users.id', '=', 'penjualans.user_id')
        ->join('pelanggans', 'pelanggans.id', '=', 'penjualans.pelanggan_id')
        ->where('pelanggans.id', $request->pelanggan_id)
        ->select(
            'penjualans.*',
            'pelanggans.nama as nama_pelanggan',
            'users.nama as nama_kasir'
        )
        ->orderBy('penjualans.tanggal', 'asc');

    // filter tanggal opsional
    if ($request->tanggal) {
        $query->whereDate('penjualans.tanggal', $request->tanggal);
    }

    $penjualan = $query->get();

    $totalSelesai = Penjualan::where('pelanggan_id', $request->pelanggan_id)
        ->when($request->tanggal, function ($q) use ($request) {
            $q->whereDate('tanggal', $request->tanggal);
        })
        ->where('status', 'Selesai')
        ->sum('total');

    $pelanggan = DB::table('pelanggans')->find($request->pelanggan_id);

    return view('laporan.pelanggan', compact('penjualan', 'totalSelesai', 'pelanggan'));
}


}
