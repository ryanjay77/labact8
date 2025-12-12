@extends('layouts.app')

@section('content')
<h2>Edit Blog Post</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('posts.update', $post->id) }}">
    @csrf
    @method('PUT')

    <div style="margin-bottom: 10px;">
        <label>Title:</label><br>
        <input type="text" name="title" value="{{ old('title', $post->title) }}" required>
    </div>

    <div style="margin-bottom: 10px;">
        <label>Body:</label><br>
        <textarea name="body" rows="5" required>{{ old('body', $post->body) }}</textarea>
    </div>

    <button type="submit">Update Post</button>
    <a href="{{ route('posts.index') }}">Back to Posts</a>
</form>
@endsection
