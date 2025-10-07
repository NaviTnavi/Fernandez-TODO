@extends('layouts.app')

@section('content')
<h3>Create Todo</h3>

<form action="{{ route('todos.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="title" value="{{ old('title') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
    </div>
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('todos.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
