@extends('layouts.app')

@section('content')
<a href="{{ route('todos.create') }}" class="btn btn-primary mb-3">New Todo</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Done</th>
            <th>Title</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($todos as $todo)
        <tr>
            <td>
                <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-sm {{ $todo->completed ? 'btn-success' : 'btn-outline-secondary' }}">
                        {{ $todo->completed ? 'Yes' : 'No' }}
                    </button>
                </form>
            </td>
            <td style="text-decoration: {{ $todo->completed ? 'line-through' : 'none' }}">{{ $todo->title }}</td>
            <td>{{ $todo->description }}</td>
            <td>
                <a href="{{ route('todos.edit', $todo) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('todos.destroy', $todo) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
