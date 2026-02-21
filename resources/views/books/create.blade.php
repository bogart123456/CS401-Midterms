@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
    <h1>Add Book</h1>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Author</label>
            <input name="author" value="{{ old('author') }}" class="form-control @error('author') is-invalid @enderror">
            @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input name="genre" value="{{ old('genre') }}" class="form-control @error('genre') is-invalid @enderror">
            @error('genre')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Published Year</label>
            <input name="published_year" value="{{ old('published_year') }}" class="form-control @error('published_year') is-invalid @enderror" type="number">
            @error('published_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-primary">Save</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
