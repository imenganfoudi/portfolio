@extends('admin.layout.layout')

@section('title', 'Éditer le Hero')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4">{{ $title }}</h1>
    <a href="{{ route('admin.heroes.index') }}" class="btn btn-outline-secondary">← Retour</a>
</div>

<div class="card p-4">
    <form action="{{ route('admin.heroes.update', $hero) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.hero._form')
        <button class="btn btn-primary mt-3">Mettre à jour</button>
    </form>
</div>
@endsection