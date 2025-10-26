@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h1>{{ $superhero->hero_name }}</h1>
        <img src="{{ $superhero->photo_url }}" width="200" class="img-thumbnail mb-3">
        <p><strong>Real Name:</strong> {{ $superhero->real_name }}</p>
        <p>{{ $superhero->description }}</p>
        <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">⬅️ Back</a>
    </div>
</div>
@endsection
