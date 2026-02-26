<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    // ESTO ES LO QUE TE FALTA: Muestra el formulario de creación
    public function create()
    {
        return view('posts.create');
    }

    // Guarda el post en la base de datos (Basado en la lógica de la Página 7)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post = new Post();
        $post->title = $request->input('title');
        $post->content = $request->input('content');
        $post->author_id = Auth::id(); // Usamos el ID del usuario logueado
        $post->save();

        return redirect()->route('posts.index');
    }
}
