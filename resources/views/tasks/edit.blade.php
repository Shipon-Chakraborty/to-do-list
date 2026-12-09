
@extends('layout.app')

@section('content')

    <h1>Edit Task</h1>

    <form method="POST" action="/tasks/{{ $task->id }}">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Task Title</label>

            <input
                class="form-control"
                name="title"
                id="title"
                type="text"
                value="{{ old('title', $task->title) }}"
            />

            @error('title')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>

            <textarea
                class="form-control"
                name="description"
                id="description"
            >{{ old('description', $task->description) }}</textarea>
        </div>

        <div class="form-group mt-3">
            <button type="submit" class="btn btn-primary">
                Update Task
            </button>
        </div>

    </form>

@endsection
