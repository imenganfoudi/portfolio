@extends('admin.layout.layout')

@section('title', 'Détails de ' . $category->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Détails de la Catégorie</h4>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <label class="text-muted small text-uppercase">Nom :</label>
                    <h5>{{ $category->name }}</h5>
                </div>

                <div class="mb-4">
                    <label class="text-muted small text-uppercase">Slug :</label>
                    <p><code>{{ $category->slug }}</code></p>
                </div>

                <div class="mb-4">
                    <label class="text-muted small text-uppercase">Description :</label>
                    <p>{{ $category->description ?? 'Aucune description disponible.' }}</p>
                </div>

                <hr>

                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary text-white">
                        ← Retour à la liste
                    </a>
                    <div>
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning">Modifier</a>
                    </div>
                </div>
            </div>
            <div class="card-footer text-muted small">
                Créée le : {{ $category->created_at->format('d/m/Y à H:i') }}
            </div>
        </div>
    </div>
</div>
@endsection