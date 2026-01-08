@extends('admin.layout.app')

@section('content')

<div id="content" class="app-content">

    <h3 class="mb-4">Edit Produk</h3>

    <div class="card">
        <div class="card-body">

            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.products.update',$product->id) }}">
            @csrf
            @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" value="{{ $product->name }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-control">
                        <option value="handphone" {{ $product->category=='handphone'?'selected':'' }}>Handphone</option>
                        <option value="komponen_pc" {{ $product->category=='komponen_pc'?'selected':'' }}>Komponen PC</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" value="{{ $product->stock }}" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" value="{{ $product->price }}" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Gambar Baru</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                </div>

                @if($product->image)
                <div class="mb-3">
                    <label class="form-label d-block">Gambar Sekarang</label>
                    <img src="/uploads/products/{{ $product->image }}" width="120" class="rounded border">
                </div>
                @endif

                <button class="btn btn-primary mt-2">Update</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary mt-2">Kembali</a>

            </form>

        </div>
    </div>

</div>

@endsection
