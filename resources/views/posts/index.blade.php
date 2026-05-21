@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-6 px-4">

        @if (session('success'))
            <div class="text-red-500">{{ session('success') }}</div>
        @endif


        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Posts</h1>

            <a href="/posts/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Create Post
            </a>
        </div>

        <div class="space-y-4">
            @foreach ($posts as $post)
                <div class="bg-white p-5 rounded shadow">

                    <h3 class="text-xl font-semibold text-gray-800">
                        {{ $post->title }}
                    </h3>

                    <p class="text-gray-600 mt-2">
                        {{ $post->content }}
                    </p>

                    <div class="flex gap-3 mt-4">

                        <a href="/posts/{{ $post->id }}/edit" class="text-blue-600 hover:underline">
                            Edit
                        </a>

                        <form method="POST" action="/posts/{{ $post->id }}" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="text-red-600 hover:underline">
                                Delete
                            </button>
                        </form>

                    </div>

                </div>
            @endforeach
        </div>

    </div>
@endsection
