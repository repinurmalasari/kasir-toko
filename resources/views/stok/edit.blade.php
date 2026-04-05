@extends('layouts.main', ['title' => 'Edit Stok'])

@section('title-content')
    <i class="fas fa-pallet mr-2"></i>
    Stok
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4 col-lg-6">
        <form method="POST" action="{{ route('stok.update', $stok->id) }}" class="card card-orange card-outline">
            @csrf
            @method('PUT')
            <div class="card-header">
                <h3 class="card-title">Ubah Stok</h3>
            </div>

            <div class="card-body">
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" class="form-control" value="{{ $stok->nama_produk }}" >
                    <input type="hidden" name="produk_id" value="{{ $stok->produk_id }}">
                    
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <x-input name="jumlah" type="text" value="{{ $stok->jumlah }}" />
                </div>

                <div class="form-group">
                    <label>Nama Suplier</label>
                    <x-input name="nama_suplier" type="text" value="{{ $stok->nama_suplier }}" />
                </div>
            </div>

            <div class="card-footer form-inline">
                <button type="submit" class="btn btn-primary">Update Stok</button>
                <a href="{{ route('stok.index') }}" class="btn btn-secondary ml-auto">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
