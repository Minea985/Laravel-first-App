<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // listing posts
    public function index()
    {
        $posts = Post::latest()->get();
        return view('posts.index', compact('posts'));
    }
    // show form create post
    public function create()
    {
        return view('posts.create');
    }

    // store post to database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);
        Post::create($request->all());

        return redirect('/posts')->with('success', 'Post created successfully.');

        return redirect('/posts');
    }


    // show form edit post
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    // update post to database
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        $post = Post::findOrFail($id);
        $post->update($request->all());

        return redirect('/posts')->with('success', 'Post updated successfully.');
    }
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    // delete post
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect('/posts')->with('success', 'Post deleted successfully.');
    }
}
