@extends('layouts.app')

@section('content')
<div class="container">
    <h1>my Todos</h1>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('todos.create') }}" class="button">+ Create New Todo</a>

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($todos as $todo)
                <tr>
                    <td>{{ $todo->title }}</td>
                    <td>{{ $todo->description }}</td>
                    <td>{{ $todo->due_date->format('Y-m-d') }}</td>
                    <td>{{ $todo->is_completed ? 'Completed' : 'Pending' }}</td>
                    <td>
                        @if(!$todo->is_completed)
                            <form action="{{ route('todos.markComplete', $todo) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Mark Complete</button>
                            </form>
                        @endif
                        <a href="{{ route('todos.edit', $todo) }}" class="button">Edit</a>
                        <form action="{{ route('todos.destroy', $todo) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete this todo?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No todos found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
