

@extends('admin.layout.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Heroes</h5>
                    <h2>{{ $heroesCount }}</h2>
                    <a href="{{ route('admin.heroes.index') }}" class="btn btn-primary mt-3">
                        View Heroes
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection