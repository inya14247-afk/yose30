<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();
        return view('home', compact('posts'));
    }

    public function search(Request $request)
    {
        $q = $request->q;

        $posts = Post::where('title','like',"%$q%")
            ->orWhere('content','like',"%$q%")
            ->get();

        return view('home', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'content'=>'required|string',
            'author'=>'required|string|max:100'
        ]);

        Post::create($request->only('title','content','author'));

        return redirect()->route('home');
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request,$id)
    {
        $post = Post::findOrFail($id);
        $post->update($request->only('title','content','author'));

        return redirect()->route('home');
    }

    public function destroy($id)
    {
        Post::destroy($id);
        return redirect()->route('home');
    }
}
