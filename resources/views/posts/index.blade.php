@extends('layouts.app')

@section('content')
<h2>My Blog Posts</h2>

<a href="{{ route('posts.create') }}">Create New Post</a>

@foreach ($posts as $post)
    <div style="margin: 20px 0; padding: 10px; border: 1px solid #ccc;">
        <h3>{{ $post->title }}</h3>
        <p>{{ Str::limit($post->body, 150) }}</p>

        <a href="{{ route('posts.edit', $post->id) }}">Edit</a>

        <form method="POST" action="{{ route('posts.destroy', $post->id) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    </div>
@endforeach
@endsection
