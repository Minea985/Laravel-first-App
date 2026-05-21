@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-6 px-4">
        <h1>Edit Post</h1>

        <form method="POST" action="/posts/{{ $post->id }}">
            @csrf
            @method('PUT')

            <input name="title" value="{{ $post->title }}"><br><br>
            <textarea name="content">{{ $post->content }}</textarea><br><br>

            <button>Update</button>
        </form>

    </div>
@endsection
