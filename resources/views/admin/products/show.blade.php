@extends('admin.layout.app')

@section('content')

<div id="content" class="app-content">

    <h3>Detail Produk</h3>

    <div class="card">
        <div class="card-body">

            <div class="row">

                {{-- KOLOM GAMBAR --}}
                <div class="col-md-4 text-center">
                    @if($product->image)
                        <img 
                            src="{{ asset('uploads/products/'.$product->image) }}" 
                            class="img-fluid rounded mb-3"
                            style="max-height:300px; object-fit:cover;"
                        >
                    @else
                        <div class="alert alert-secondary">
                            Tidak ada gambar
                        </div>
                    @endif
                </div>

                {{-- KOLOM DETAIL --}}
                <div class="col-md-8">

                    <p><strong>Nama :</strong> {{ $product->name }}</p>
                    <p><strong>Kategori :</strong> {{ $product->category }}</p>
                    <p><strong>Harga :</strong> Rp {{ number_format($product->price) }}</p>
                    <p><strong>Stock :</strong> {{ $product->stock }}</p>
                    <p><strong>Deskripsi :</strong> {{ $product->description }}</p>

                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </div>

        </div>
    </div>

</div>

@endsection
