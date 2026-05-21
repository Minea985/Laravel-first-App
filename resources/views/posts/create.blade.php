@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-6 px-4">
        <h1>Create post<h1>



                <form action="/posts" method="post">
                    @csrf
                    <label for="">Title</label> <br>
                    <input type="text" name="title"> <br>

                    <label for="">Content</label> <br>
                    <textarea name="content"></textarea> <br>

                    <button>Create</button>
                </form>
    </div>
@endsection
