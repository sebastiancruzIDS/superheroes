@extends('layout')

@section('content')
<h1 class="mb-4 text-center">🦸‍♂️ Superheroes</h1>

<a href="{{ route('superheroes.create') }}" class="btn btn-success mb-3">➕ Add Superhero</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@foreach($superheroes as $hero)
<div class="card mb-3 shadow-sm">
    <div class="card-body">
        <h3>{{ $hero->hero_name }}</h3>
        <p><strong>Real Name:</strong> {{ $hero->real_name }}</p>
        <img src="{{ $hero->photo_url }}" width="120" class="img-thumbnail mb-2">
        <p>{{ $hero->description }}</p>

        <a href="{{ route('superheroes.show', $hero) }}" class="btn btn-info">👁️ View</a>
        <a href="{{ route('superheroes.edit', $hero) }}" class="btn btn-warning">✏️ Edit</a>

        <form action="{{ route('superheroes.destroy', $hero) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" onclick="return confirm('Delete this superhero?')">🗑️ Delete</button>
        </form>
    </div>
</div>
@endforeach
@endsection
