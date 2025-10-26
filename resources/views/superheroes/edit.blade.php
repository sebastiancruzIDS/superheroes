@extends('layout')

@section('content')
<h1 class="mb-4">✏️ Edit Superhero</h1>

<form action="{{ route('superheroes.update', $superhero) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Real Name:</label>
        <input type="text" name="real_name" class="form-control" value="{{ $superhero->real_name }}" required>
    </div>

    <div class="form-group">
        <label>Hero Name:</label>
        <input type="text" name="hero_name" class="form-control" value="{{ $superhero->hero_name }}" required>
    </div>

    <div class="form-group">
        <label>Photo URL:</label>
        <input type="url" name="photo_url" class="form-control" value="{{ $superhero->photo_url }}" required>
    </div>

    <div class="form-group">
        <label>Description:</label>
        <textarea name="description" class="form-control" rows="3">{{ $superhero->description }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary mt-2">Update</button>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary mt-2">Cancel</a>
</form>
@endsection
