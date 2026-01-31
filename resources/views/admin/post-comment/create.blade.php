@extends('layouts.admin')

@section('title', 'One to Many relationship')

@section('content')
    <form action="{{ route('post-comment.store') }}" method="POST">
        @csrf

        <input name="title" class="form-control mb-2" placeholder="Title">
        <textarea name="body" class="form-control mb-2" placeholder="Body"></textarea>

        <input name="comments[]" class="form-control mb-2" placeholder="Comment 1">
        <input name="comments[]" class="form-control mb-2" placeholder="Comment 2">

        <button class="btn btn-success">Save</button>
    </form>

@endsection
