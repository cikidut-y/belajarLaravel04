<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Edit Produk</h4>
        </div>
        <div class="card-body">
            <form action="/product/{{ $product->id_product }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name_product" class="form-label">Nama Produk</label>
                    <input
                        type="text"
                        name="name_product"
                        id="name_product"
                        class="form-control @error('name_product') is-invalid @enderror"
                        value="{{ old('name_product', $product->name_product) }}"
                    >
                    @error('name_product')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="stock_product" class="form-label">Stok Produk</label>
                    <input
                        type="number"
                        name="stock_product"
                        id="stock_product"
                        class="form-control @error('stock_product') is-invalid @enderror"
                        value="{{ old('stock_product', $product->stock_product) }}"
                    >
                    @error('stock_product')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="price_product" class="form-label">Harga Produk</label>
                    <input
                        type="number"
                        name="price_product"
                        id="price_product"
                        class="form-control @error('price_product') is-invalid @enderror"
                        value="{{ old('price_product', $product->price_product) }}"
                    >
                    @error('price_product')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="desc_product" class="form-label">Deskripsi Produk</label>
                    <textarea
                        name="desc_product"
                        id="desc_product"
                        rows="3"
                        class="form-control @error('desc_product') is-invalid @enderror"
                    >{{ old('desc_product', $product->desc_product) }}</textarea>
                    @error('desc_product')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="/product" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>