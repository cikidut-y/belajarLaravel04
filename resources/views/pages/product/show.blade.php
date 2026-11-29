@extends('layouts.master')

@section('content')
<h1>Daftar produk kami</h1>
<hr>

<a href="/product/addProduct" class="btn btn-primary mb-3">Tambah Data</a>

@if (session('message'))
<div class="alert alert-success">{{ session('message') }}</div>
@endif

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-header">
        Produk Kami
    </div>

    <div class="alert alert-primary m-3 mb-0">
        <b>Nama Toko : </b> {{ $data_toko['nama_toko'] }}
        <br>
        <b>Alamat Toko : </b> {{ $data_toko['alamat_toko'] }}
        <br>
        <b>Status Toko : </b> {{ $data_toko['status_toko'] }}
    </div>

    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Produk</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data_produk as $item)
                <tr>
                    <th scope="row">
                        {{ ($data_produk->perPage() * ($data_produk->currentPage() - 1)) + $loop->iteration }}
                    </th>

                    <td>{{ $item->name_product }}</td>
                    <td>{{ $item->stock_product }}</td>
                    <td>Rp. {{ number_format($item->price_product, 0, ',', '.') }}</td>
                    <td>{{ $item->desc_product }}</td>

                    <td>
                        <div class="d-flex gap-1">
                            <a href="/product/{{ $item->id_product }}" class="btn btn-info btn-sm">
                                Detail
                            </a>

                            <a href="/product/{{ $item->id_product }}/edit" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <button
                                type="button"
                                class="btn btn-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $item->id_product }}"
                            >
                                Hapus
                            </button>
                        </div>

                        <!-- Modal Konfirmasi Hapus -->
                        <div class="modal fade" id="deleteModal{{ $item->id_product }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">KONFIRMASI ULANG !!!</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Apakah Anda yakin ingin menghapus produk <b>{{ $item->name_product }}</b>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form action="/product/{{ $item->id_product }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div>
            {{ $data_produk->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection