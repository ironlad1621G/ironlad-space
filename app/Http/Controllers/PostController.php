<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use HasFactory;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'author' => $request->author,
        ]);

        return redirect('/posts')->with('success', 'Post berhasil dibuat!');
    }

    public function show($id)
    {
        $post = Post::find($id);
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = Post::find($id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::find($id);
        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'author' => $request->author,
        ]);

        return redirect('/posts')->with('success', 'Post berhasil diupdate!');
    }

    public function destroy($id)
    {
        Post::find($id)->delete();
        return redirect('/posts')->with('success', 'Post berhasil dihapus!');
    }
}