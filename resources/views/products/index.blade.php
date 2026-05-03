@extends('layouts.app')
@section('content')
<h2>Daftar Produk</h2>

<a href="/products/create" class="btn">Tambah Produk</a>

@foreach ($products as $p)
    <div class="card">
        <h3>{{ $p->nama }}</h3>
        <p>{{ $p->harga }}</p>

        <a href="/products/{{ $p->id }}/edit" class="btn">Edit</a>

        <form action="/products/{{ $p->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Hapus</button>
        </form>
        <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}" width="100">
    </div>
@endforeach
@endsection