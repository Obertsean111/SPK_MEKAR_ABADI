@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between"><div><h3>Data Produk</h3><p class="text-muted">Master produk yang menjadi alternatif SPK. Data stok dikelola pada menu Data Stok.</p></div><a class="btn btn-dark" href="{{route('products.create')}}">+ Tambah Produk</a></div>
<div class="card p-3"><table class="table align-middle"><thead><tr><th>Kode</th><th>Nama</th><th>Harga</th><th>Aksi</th></tr></thead><tbody>@foreach($products as $p)<tr><td>{{$p->code}}</td><td>{{$p->name}}</td><td>Rp {{number_format($p->price,2,',','.')}}</td><td class="d-flex gap-1"><a href="{{route('products.edit',$p)}}" class="btn btn-sm btn-outline-secondary">Edit</a><form method="post" action="{{route('products.destroy',$p)}}">@csrf @method('delete')<button onclick="return confirm('Hapus produk?')" class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@endforeach</tbody></table>{{$products->links()}}</div>
@endsection
