@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="topbar" style="margin-bottom: 8px;">
            <h2 style="margin:0;">Your Tasks</h2>
            <a href="{{ route('tasks.create') }}" class="btn">+ Create Task</a>
        </div>

        @if($tasks->count() === 0)
            <p class="muted">No tasks yet.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->status }}</td>
                        <td>{{ $task->description ?: '-' }}</td>
                        <td>
                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline">Edit</a>
                            <span style="display:inline-block; width:8px;"></span>
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Delete this task?')" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div style="margin-top: 14px;">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>
@endsection
