<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Post
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('posts.update', $post) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium">Title:</label>
                        <input type="text" name="title" value="{{ old('title', $post->title) }}" class="border rounded w-full px-3 py-2">
                        @error('title') <p class="text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Content:</label>
                        <textarea name="content" class="border rounded w-full px-3 py-2">{{ old('content', $post->content) }}</textarea>
                        @error('content') <p class="text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
                    <a href="{{ route('posts.index') }}" class="text-gray-700 ml-4">Cancel</a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
