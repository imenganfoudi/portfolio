@extends('admin.layout.layout')

@section('title', 'Créer un Hero')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4">{{ $title }}</h1>
    <a href="{{ route('admin.heroes.index') }}" class="btn btn-outline-secondary">← Retour</a>
</div>

<div class="card p-4">
    <form action="{{ route('admin.heroes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.hero._form')
        <button class="btn btn-primary mt-3">Enregistrer</button>
    </form>
</div>
@endsection