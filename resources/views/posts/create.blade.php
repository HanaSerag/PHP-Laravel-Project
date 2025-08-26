<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create New Post
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('posts.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="title" class="block font-medium">Title:</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required class="border rounded w-full px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label for="content" class="block font-medium">Content:</label>
                        <textarea name="content" id="content" rows="5" required class="border rounded w-full px-3 py-2">{{ old('content') }}</textarea>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save Post</button>
                        <a href="{{ route('posts.index') }}" class="text-gray-700">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
