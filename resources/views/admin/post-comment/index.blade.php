@extends('layouts.admin')

@section('title', 'One to Many relationship')

@section('content')
    <h2>Post List (One to Many)</h2>
    <p>A one-to-many relationship is used to define relationships where a single model is the parent to one or more child models. For example, a blog post may have an infinite number of comments. Like all other Eloquent relationships, one-to-many</p>
    <a href="{{ route('post-comment.create') }}" class="btn btn-primary mb-3">Add Post</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Body</th>
                <th>Comments</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
                <tr>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->body }}</td>
                    <td>
                        <ul>
                            @foreach ($post->comments as $c)
                                <li>{{ $c->comment }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <a href="{{ route('post-comment.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('post-comment.destroy', $post->id) }}" method="POST"
                            style="display:inline-block">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
