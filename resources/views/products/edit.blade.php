@extends('layouts.app')
@section('content')
<h2>Edit Produk</h2>

<form method="POST" action="/products/{{ $product->id }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input name="nama" value="{{ $product->nama }}">
    <input name="harga" value="{{ $product->harga }}">
    <textarea name="deskripsi">{{ $product->deskripsi }}</textarea>
    <img src="{{ asset('storage/' . $product->gambar) }}">
    <br>
    <input name="gambar" type="file"><br><br>

    <button class="btn">Update</button>
</form>
