<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Post;
use App\Http\Requests\SaveRequest as SavePostRequest;

class PostController extends Controller
{
    public function index()
    {
        $post = Post::get();

        return view('posts.index', ['posts' => $post]);
    }

    public function show(Post $post)
    {
        return view('posts.show', ['post' => $post]);
    }

    public function edit(Post $post)
    {
        return view('posts.edit', ['post' => $post]);
    }

    public function update(SavePostRequest $request, Post $post)
    {
        $post->update($request->validated());
        return to_route('posts.show', $post)->with('success', 'Post actualizado correctamente.');
    }

    public function create()
    {
        return view('posts.create', ['post' => new Post]);
    }

    public function store(SavePostRequest $request)
    {
        Post::create($request->validated());
        return to_route('posts.index')->with('success', 'Post creado correctamente.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return to_route('posts.index')->with('success', 'Post eliminado correctamente.');
    }

}
