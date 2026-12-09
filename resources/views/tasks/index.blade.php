
@extends('layout.app')

@section('content')

    <h1>Task List</h1>

    <form action="/tasks" method="GET" class="mb-3">

        <div class="input-group">

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search tasks..."
                value="{{ $search ?? '' }}"
            >

            <button type="submit" class="btn btn-primary">
                Search
            </button>

            <a href="/tasks" class="btn btn-secondary">
                Clear
            </a>

        </div>

    </form>

    <a href="/tasks/create" class="btn btn-primary mb-3">
        Create New Task
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @forelse($tasks as $task)

        <div class="card mb-3">
            <div class="card-body">

                <h5 class="card-title">
                    {{ $task->title }}
                </h5>

                <p class="card-text">
                    {{ $task->description }}
                </p>

                <a href="/tasks/{{ $task->id }}/edit"
                   class="btn btn-warning">
                    Edit
                </a>

                <form action="/tasks/{{ $task->id }}"
                      method="POST"
                      style="display: inline;">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger"
                            onclick="return confirm('Are you sure you want to delete this task?')">
                        Delete
                    </button>

                </form>

            </div>
        </div>

    @empty

        <p>No tasks found.</p>

    @endforelse

@endsection
