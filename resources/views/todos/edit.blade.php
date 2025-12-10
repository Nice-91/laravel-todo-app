@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Todo</h1>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('todos.update', $todo) }}">
        @csrf
        @method('PUT')

        <label>Title:</label><br>
        <input type="text" name="title" value="{{ old('title', $todo->title) }}" required><br><br>

        <label>Description:</label><br>
        <textarea name="description">{{ old('description', $todo->description) }}</textarea><br><br>

        <label>Due Date:</label><br>
        <input type="date" name="due_date" value="{{ old('due_date', $todo->due_date->format('Y-m-d')) }}" required><br><br>

        <label>
            <input type="checkbox" name="is_completed" value="1" {{ $todo->is_completed ? 'checked' : '' }}>
            Completed
        </label><br><br>

        <button type="submit" class="button">Update</button>
    </form>

    <a href="{{ route('todos.index') }}" class="button" style="margin-top: 15px; display: inline-block;">Back to list</a>
</div>
@endsection
