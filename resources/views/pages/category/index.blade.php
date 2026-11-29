@extends('layouts.master')

@section('content')
<h1>Daftar Kategori</h1>
<hr>

<div class="card">
    <div class="card-header">
        Kategori Kami
    </div>

    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kategori as $item)
                <tr>
                    <th scope="row">
                        {{ ($kategori->perPage() * ($kategori->currentPage() - 1)) + $loop->iteration }}
                    </th>
                    <td>{{ $item->name_category ?? $item->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->desc_category ?? $item->deskripsi ?? '-' }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-warning btn-sm">Edit</button>
                            <button type="button" class="btn btn-danger btn-sm">Hapus</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-2">
            <div>Halaman : {{ $kategori->currentPage() }}</div>
            <div>Jumlah Data : {{ $kategori->total() }}</div>
            <div>Data Per Halaman : {{ $kategori->perPage() }}</div>
        </div>

        <div class="mt-3">
            {{ $kategori->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection