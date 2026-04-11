<x-app-layout>
    <x-slot name="header">
        <h2>Admin - Hero</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <h5>{{ $hero->title }}</h5>
                    <p>{{ $hero->slogan }}</p>
                    <a href="{{ route('admin.heroes.edit', $hero->id) }}" class="btn btn-primary">
                        Modifier
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>