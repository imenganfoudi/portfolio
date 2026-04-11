@extends('admin.layout.layout')

@section('title', 'Ajouter une Catégorie')

@section('content')
<div class="card">
    <div class="card-header">Ajouter une catégorie</div>
    <div class="card-body">
        <form action="{{ route('admin.categories.index') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nom de la catégorie</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
            </div>

            <button type="submit" class="btn btn-success">Enregistrer</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Retour</a>
        </form>
    </div>
</div>
@endsection