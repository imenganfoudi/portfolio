@extends('layouts.app')

@section('content')
<h1>Détails Produit</h1>

<p>Name: {{ $product->name }}</p>
<p>Price: {{ $product->price }}</p>
<p>Description: {{ $product->description }}</p>

<a href="{{ route('admin.products.index') }}">Back</a>
@endsection