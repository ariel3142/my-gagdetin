@extends('landing.layout.app')

@section('content')
<div class="container mt-5">
    <h2>Checkout</h2>

    @if(session('cart') && count(session('cart')) > 0)
        <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <table class="table table-bordered">
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                </tr>
                @php $grandTotal = 0; @endphp
                @foreach(session('cart') as $item)
                    @php $total = $item['price'] * $item['quantity']; @endphp
                    @php $grandTotal += $total; @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>Rp {{ number_format($total,0,',','.') }}</td>
                    </tr>
                    <input type="hidden" name="products[{{ $item['id'] }}][id]" value="{{ $item['id'] }}">
                    <input type="hidden" name="products[{{ $item['id'] }}][quantity]" value="{{ $item['quantity'] }}">
                @endforeach
                <tr>
                    <td colspan="3" class="text-end"><strong>Total Bayar</strong></td>
                    <td><strong>Rp {{ number_format($grandTotal,0,',','.') }}</strong></td>
                </tr>
            </table>

            <div class="mb-3">
                <label for="method" class="form-label"><strong>Pilih Metode Pembayaran</strong></label>
                <select name="method" id="method" class="form-control" required>
                    <option value="">-- Pilih Metode --</option>
                    <option value="cash">Cash</option>
                    <option value="transfer">Transfer</option>
                </select>
            </div>

            <div id="transfer-section" style="display:none;">
                <p>Nomor Virtual Account akan muncul setelah submit.</p>
                <div class="mb-3">
                    <label for="proof" class="form-label">Upload Bukti Transfer</label>
                    <input type="file" name="proof" id="proof" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Bayar Sekarang</button>
        </form>
    @else
        <p>Keranjang belanja kosong.</p>
    @endif
</div>

<script>
    const methodSelect = document.getElementById('method');
    const transferSection = document.getElementById('transfer-section');

    methodSelect.addEventListener('change', function() {
        if(this.value === 'transfer'){
            transferSection.style.display = 'block';
        } else {
            transferSection.style.display = 'none';
        }
    });
</script>
@endsection
