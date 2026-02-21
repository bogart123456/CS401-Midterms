@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
    <h1>Edit Book</h1>

    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" value="{{ old('title', $book->title) }}" class="form-control @error('title') is-invalid @enderror">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Author</label>
            <input name="author" value="{{ old('author', $book->author) }}" class="form-control @error('author') is-invalid @enderror">
            @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input name="genre" value="{{ old('genre', $book->genre) }}" class="form-control @error('genre') is-invalid @enderror">
            @error('genre')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Published Year</label>
            <input name="published_year" value="{{ old('published_year', $book->published_year) }}" class="form-control @error('published_year') is-invalid @enderror" type="number">
            @error('published_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
