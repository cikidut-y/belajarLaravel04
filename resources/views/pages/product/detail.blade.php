@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-header">Detail Data Produk</div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm-6">
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" class="form-control" value="{{ $product->name_product }}" readonly>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="mb-3">
                    <label class="form-label">Stock Produk</label>
                    <input type="text" class="form-control" value="{{ $product->stock_product }}" readonly>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="mb-3">
                    <label class="form-label">Harga Produk</label>
                    <input type="text" class="form-control" value="Rp. {{ number_format($product->price_product, 0, ',', '.') }}" readonly>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating">
                    <textarea class="form-control" rows="10" readonly>{{ $product->desc_product }}</textarea>
                    <label>Deskripsi Produk</label>
                </div>
            </div>
            <div class="col-sm-12 mt-3">
                <a href="/product/{{ $product->id_product }}/edit" class="btn btn-warning">Edit Data</a>
                <a href="/product" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection