@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Edit Post</h1>

        <form action="{{ route('posts.update', $post) }}" method="POST">
            @csrf
            @method('PUT')
            
            <label>Title:</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}">
            @error('title') <p style="color:red">{{ $message }}</p> @enderror

            <br>

            <label>Content:</label>
            <textarea name="content">{{ old('content', $post->content) }}</textarea>
            @error('content') <p style="color:red">{{ $message }}</p> @enderror

            <br>
            <button type="submit">Update</button>
        </form>
    </div>
@endsection
