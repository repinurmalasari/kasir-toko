@extends('layouts.main', ['title' => 'produk'])

@section('title-content')
    <i class="fas fa-box-open mr-2"></i>
    Produk
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4 col-lg-6">
        <form method="post" class="card card-orange card-ouutline"
        action="{{ route('produk.update', [
            'produk' => $produk->id,
            ]) }}">
            <div class="card-header">
                <h3 class="card-title">Ubah Produk</h3>
            </div>

            <div class="card-body">
                @csrf 
                @method('PUT')
                <div class="form-group">
                    <label>Kode Produk</label>
                    <x-input name="kode_produk" type="text" :value="$produk->kode_produk" />
                </div>
                <div class="form-group">
                    <label>Nama Produk</label>
                    <x-input name="nama_produk" type="text" :value="$produk->nama_produk" />
                </div>
                <div class="form-group">
                    <label>Harga Modal</label>
                    <x-input name="harga_produk" type="number" :value="$produk->harga_produk" />
                </div>
                <div class="form-group">
                    <label>Margin Keuntungan (%)</label>
                    <x-input name="margin" type="number" :value="$produk->margin" min="0" max="100" />
                </div>
                <div class="form-group">
                    <label>Diskon (%)</label>
                    <x-input name="diskon" type="number" :value="$produk->diskon" min="0" max="100" />
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <x-select name="kategori_id" :options="$kategoris" :value="$produk->kategori_id" />
                </div>
            </div>
            <div class="card-footer form-inline">
                <button type="submit" class="btn btn-primary">
                    Update Produk
                </button>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary ml-auto">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection