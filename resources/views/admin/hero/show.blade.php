@extends('admin.layout.layout')
@section('title', 'Admin - Show Hero')
@section('content')
<div class="container">
    <h1 class="mb-4">Hero Details</h1>
    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ $hero->name }}" readonly>
    </div>
    <div class="form-group">
        <label for="description">Description</label>
        <textarea class="form-control" id="description" name="description" readonly>{{ $hero->description }}</textarea>
    </div>
    <a href="{{ route('admin.heroes.edit', $hero->id) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('admin.heroes.index') }}" class="btn btn-secondary">Back to List</a>
</div>
@endsection