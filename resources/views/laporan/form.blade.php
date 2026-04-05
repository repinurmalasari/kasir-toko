@extends('layouts.main', ['title' => 'Laporan'])
@section('title-content')
    <i class="fas fa-print mr-2"></i>
    Laporan
@endsection

@section('content')
    <div class="row">
    <div class="col-lg-6 col-xl-4">
        <form target="_blank" method="GET" action="{{ route ('laporan.harian') }}"
        class="card card-orange card-outline">
    <div class="card-header">
        <h3 class="card-title">Buat Laporan Harian</h3>
    </div>
    <div class="card-body">
        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control">
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-print mr-2"></i>  Cetak
        </button>
        </div>
    </form>
 </div>

 <div class="col-lg-6 col-xl-4">
    <form target="_blank" method="get" action="{{ route('laporan.bulanan') }}" 
    class="card card-orange card-outline">
    <div class="card-header">
        <h3 class="card-title"> Buat Laporan Bulanan </h3>
    </div>

    <div class="card-body">
        <div class="form-group row">
            <div class="col">
                <label>Bulan</label>
                
@php
    $pilihan = ['Pilih Bulan:', 'Januari', 'Februari', 'Maret', 'April', 'Mei',
    'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

    <select name="bulan" class="form-control">
@foreach ($pilihan as $key => $value)
    <option value="{{ $key ? $key : '' }}">{{ $value }}</option>
@endforeach
        </select>
    </div>

    <div class="col">
    <label>Tahun</label>
    <select name="tahun" class="form-control">
    <option value="">Pilih Tahun:</option>
@php
    $tahun = date('Y');
    $max = $tahun - 5;
@endphp

@for ($tahun; $tahun > $max ; $tahun--)
    <option value="{{ $tahun }}">{{ $tahun }}</option>
@endfor
            </select>
        </div>
    </div>
</div>

<div class="card-footer">
<button type="submit" class="btn btn-primary">
<i class="fas fa-print mr-2"></i> Cetak
                </button>
            </div>
        </form>
    </div>

<div class="col-lg-6 col-xl-4">
    <form target="_blank" method="GET" action="{{ route('laporan.rekap.keuntungan') }}"
        class="card card-orange card-outline">
        <div class="card-header">
            <h3 class="card-title">Rekap Keuntungan</h3>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label>Tanggal Acuan</label>
                <input type="date" name="tanggal" class="form-control" required>
                <small class="text-muted">Digunakan untuk ambil bulan & tahun otomatis</small>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-print mr-2"></i> Cetak
            </button>
        </div>
    </form>
</div> 

<div class="col-lg-6 col-xl-4">
    <form target="_blank" method="GET" action="{{ route('laporan.pelanggan') }}"
        class="card card-orange card-outline">
        <div class="card-header">
            <h3 class="card-title"> Laporan Per Pelanggan</h3>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label>Pelanggan</label>
                <select name="pelanggan_id" class="form-control" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach ($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}">{{ $pelanggan->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group mt-2">
                <label>Tanggal (opsional)</label>
                <input type="date" name="tanggal" class="form-control">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-print mr-2"></i> Cetak
            </button>
        </div>
    </form>
</div>


@endsection