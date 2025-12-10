@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Todo</h1>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('todos.store') }}">
        @csrf
        <label>Title:</label><br>
        <input type="text" name="title" value="{{ old('title') }}" required><br><br>

        <label>Description:</label><br>
        <textarea name="description">{{ old('description') }}</textarea><br><br>

        <label>Due Date:</label><br>
        <input type="date" name="due_date" value="{{ old('due_date') ?? date('Y-m-d') }}" required><br><br>

        <button type="submit" class="button">Create</button>
    </form>

    <a href="{{ route('todos.index') }}" class="button" style="margin-top: 15px; display: inline-block;">Back to list</a>
</div>
@endsection
