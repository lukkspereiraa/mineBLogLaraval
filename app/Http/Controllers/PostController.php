<?php

namespace App\Http\Controllers; // A correção está aqui

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Método para exibir todos os posts
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', ['posts' => $posts]);
    }

    // Método para mostrar o formulário de criação
    public function create()
    {
        return view('posts.create');
    }

    // Método para salvar o novo post no banco
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $post = new Post;

        $file_name = time() . '.' . request()->image->getClientOriginalExtension();
        request()->image->move(public_path('images'), $file_name);

        $post->title = $request->title;
        $post->description = $request->description;
        $post->image = $file_name;

        $post->save();

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }
}
