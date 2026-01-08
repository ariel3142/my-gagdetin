@extends('admin.layout.app')

@section('content')

<div id="content" class="app-content">

    <h3 class="mb-4">Manajemen Produk</h3>

    <div class="card">
        <div class="card-body">

            <a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">
                Tambah Produk
            </a>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama</th>
                            <th width="15%">Kategori</th>
                            <th width="15%">Harga</th>
                            <th width="10%">Stock</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->name }}</td>
                            <td>{{ ucfirst($p->category) }}</td>
                            <td>Rp {{ number_format($p->price) }}</td>
                            <td>{{ $p->stock }}</td>
                            <td>
                                <a href="{{ route('admin.products.show',$p->id) }}" class="btn btn-info btn-sm">
                                    Detail
                                </a>
                                <a href="{{ route('admin.products.edit',$p->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.products.destroy',$p->id) }}"
                                      method="POST"
                                      style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Hapus?')"
                                            class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection
