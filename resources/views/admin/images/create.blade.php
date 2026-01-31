@extends('layouts.admin')

@section('content')
    <h4>
        Upload Image</h4>

    <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name', $image->name ?? '') }}" class="form-control" required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Image @if (isset($image) && $image->image)
                    <small>(leave empty to keep current)</small>
                @endif
            </label>
            <input id="image" type="file" name="image" class="form-control" accept="image/*"
                {{ isset($image) ? '' : 'required' }}>
            @error('image')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <img id="preview" src="{{ isset($image) ? Storage::url($image->image) : '' }}"
                style="max-width:200px; max-height:200px; display: {{ isset($image) ? 'block' : 'none' }};">
        </div>

        <button class="btn btn-primary" type="submit">Submit</button>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    document.getElementById('image')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('preview');
        if (!file) {
            preview.style.display = 'none';
            preview.src = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
</script>


    </form>
@endsection



