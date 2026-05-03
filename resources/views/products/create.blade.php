@extends('layouts.app')

@section('content')
    <h2>Tambah Produk</h2>

<form method="POST" action="/products" enctype="multipart/form-data">
    @csrf

    <input name="nama" placeholder="Nama Produk">
    <input name="harga" placeholder="Harga">
    <textarea name="deskripsi" placeholder="Deskripsi"></textarea>
    <input name="gambar" type="file">

    <button class="btn">Tambah</button>
</form>
@endsection
