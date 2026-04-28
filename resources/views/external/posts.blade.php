@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 style="margin-top:0;">External Posts</h2>
        <p class="muted">Fetched from JSONPlaceholder.</p>

        @if($error)
            <div class="alert alert-error">{{ $error }}</div>
        @elseif(!$posts || $posts->count() === 0)
            <p class="muted">No posts available.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Short Description</th>
                </tr>
                </thead>
                <tbody>
                @foreach($posts as $post)
                    <tr>
                        <td>{{ $post['id'] }}</td>
                        <td>{{ $post['title'] }}</td>
                        <td>{{ $post['short_description'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div style="margin-top: 14px;">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
@endsection
