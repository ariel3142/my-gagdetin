@extends('admin.layout.app')

@section('content')

<div id="content" class="app-content">
        <h3 class="mb-4">Manage Payments</h3>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                @if($payments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Produk</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Bukti</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $p)
                            <tr>
                                <td>{{ $p->user->name }}</td>
                                <td>{{ $p->product->name }}</td>
                                <td>Rp {{ number_format($p->total_price, 0, ',', '.') }}</td>
                                <td>{{ strtoupper($p->method) }}</td>
                                <td>
                                    @if($p->status == 'verified')
                                        <span class="badge bg-success">Verified</span>
                                    @elseif($p->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->proof)
                                        <img src="{{ asset('uploads/payments/'.$p->proof) }}" width="80" class="img-thumbnail">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-2">
                                        @if($p->status == 'pending')
                                        <form action="{{ route('admin.payments.verify', $p->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-success btn-sm">Verifikasi</button>
                                        </form>
                                        @endif

                                        <form action="{{ route('admin.payments.delete', $p->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <p class="text-muted">Belum ada pembayaran masuk.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
