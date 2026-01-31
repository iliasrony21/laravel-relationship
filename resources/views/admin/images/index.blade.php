@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Images</h3>
    <a href="{{ route('upload.create') }}" class="btn btn-primary">Upload New</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($images->count())
<div class="row">
    @foreach($images as $img)
    <div class="col-md-3 mb-4">
        <div class="card">
            <img src="{{ $img->image }}" class="card-img-top" style="height:180px; object-fit:cover;">
            <div class="card-body">
                <h5 class="card-title">{{ $img->name }}</h5>

                {{--  <a href="{{ route('images.show', $img) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('images.edit', $img) }}" class="btn btn-sm btn-warning">Edit</a>  --}}

                {{--  <form action="{{ route('images.destroy', $img) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this image?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>  --}}
            </div>
        </div>
    </div>
    @endforeach
</div>

{{ $images->links() }}
@else
<p>No images found. <a href="{{ route('upload.create') }}">Upload one</a>.</p>
@endif
@endsection

