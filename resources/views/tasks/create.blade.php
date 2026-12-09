
@extends('layout.app')

@section('content')

    <h1>New Task</h1>

    <form method="POST" action="/tasks">

        @csrf

        <div class="form-group">
            <label for="title">Task Title</label>

            <input
                class="form-control"
                name="title"
                id="title"
                type="text"
                value="{{ old('title') }}"
            />

            @error('title')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Task Description</label>

            <textarea
                class="form-control"
                name="description"
                id="description"
            >{{ old('description') }}</textarea>
        </div>

        <div class="form-group mt-3">
            <button type="submit" class="btn btn-primary">
                Create Task
            </button>
        </div>

    </form>

@endsection
