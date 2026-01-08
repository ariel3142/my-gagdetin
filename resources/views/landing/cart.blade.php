@extends('landing.layout.app')

@section('content')
<div class="container mt-5">
    <h2>Keranjang Belanja</h2>

    @if(session('cart') && count(session('cart')) > 0)
        <table class="table table-bordered mt-3">
            <tr>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
            @php $grandTotal = 0; @endphp
            @foreach(session('cart') as $item)
                @php $grandTotal += $item['price'] * $item['quantity']; @endphp
                <tr>
                    <td><img src="{{ asset('uploads/products/'.$item['image']) }}" width="80"></td>
                    <td>{{ $item['name'] }}</td>
                    <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}</td>
                    <td>
                        <form action="{{ route('cart.remove') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" class="text-end"><strong>Total Bayar</strong></td>
                <td colspan="2"><strong>Rp {{ number_format($grandTotal,0,',','.') }}</strong></td>
            </tr>
        </table>

        <div class="mt-3">
            <a href="{{ route('landing.checkout') }}" class="btn btn-success">Lanjut ke Checkout</a>
        </div>
    @else
        <p>Keranjang belanja kosong.</p>
    @endif
</div>
@endsection
