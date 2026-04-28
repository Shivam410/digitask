@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 760px; margin: 0 auto;">
        <h2 style="margin-top:0;">Edit Task #{{ $task->id }}</h2>
        <p class="muted">Update task details.</p>

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="grid">
            @csrf
            @method('PUT')
            <div>
                <label class="label">Title</label>
                <input class="input" type="text" name="title" value="{{ old('title', $task->title) }}" required>
            </div>
            <div>
                <label class="label">Status</label>
                <select name="status" required>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $task->status) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Description</label>
                <textarea name="description" rows="4">{{ old('description', $task->description) }}</textarea>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn">Update Task</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline">Back</a>
            </div>
        </form>
    </div>
@endsection
