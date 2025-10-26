@extends('layout')

@section('content')
<h1 class="mb-4">➕ Add New Superhero</h1>

<form action="{{ route('superheroes.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label>Real Name:</label>
        <input type="text" name="real_name" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Hero Name:</label>
        <input type="text" name="hero_name" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Photo URL:</label>
        <input type="url" name="photo_url" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Description:</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    <button type="submit" class="btn btn-success mt-2">Save</button>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary mt-2">Cancel</a>
</form>
@endsection
