@extends('layouts.admin')

@section('title', 'One to Many relationship')

@section('content')
   <form action="{{ route('post-comment.update',$post->id) }}" method="POST">
@csrf @method('PUT')

<input name="title" value="{{ $post->title }}" class="form-control mb-2">
<textarea name="body" class="form-control mb-2">{{ $post->body }}</textarea>

@foreach($post->comments as $c)
<input name="comments[]" value="{{ $c->comment }}" class="form-control mb-2">
@endforeach

<button class="btn btn-success">Update</button>
</form>


@endsection
