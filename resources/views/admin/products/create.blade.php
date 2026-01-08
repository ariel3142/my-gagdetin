@extends('admin.layout.app')

@section('content')

<div id="content" class="app-content">

    <h3 class="mb-4">Tambah Produk</h3>

    <div class="card">
        <div class="card-body">

            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.products.store') }}">
            @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-control">
                        <option value="handphone">Handphone</option>
                        <option value="komponen_pc">Komponen PC</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Gambar Produk</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                </div>

                <button class="btn btn-success mt-2">Simpan</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary mt-2">Kembali</a>

            </form>

        </div>
    </div>

</div>

@endsection
