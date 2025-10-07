@extends('layouts.app')

@section('content')
<h3>Edit Todo</h3>

<form action="{{ route('todos.update', $todo) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="title" value="{{ old('title', $todo->title) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control">{{ old('description', $todo->description) }}</textarea>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('todos.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
