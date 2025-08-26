@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create New Post</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div>
            <label for="title">Title:</label><br>
            <input type="text" name="title" id="title" value="{{ old('title') }}" required>
        </div>

        <div style="margin-top: 10px;">
            <label for="content">Content:</label><br>
            <textarea name="content" id="content" rows="5" required>{{ old('content') }}</textarea>
        </div>

        <div style="margin-top: 10px;">
            <button type="submit">Save Post</button>
            <a href="{{ route('posts.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
