<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->isMethod('post')) {
            // Traiter la soumission du formulaire
            $validated = $request->validate([
                'postTitle' => 'required|string|max:255',
                'postContent' => 'required|string',
            ]);

            Post::create([
                'title' => $validated['postTitle'],
                'content' => $validated['postContent'],
                'user_id' => Auth::id(),
            ]);

            // return redirect()->route('index')->with('success', 'Post créé avec succès !');
            return redirect()->route('posts.index')->with('success', 'Post créé avec succès !');
        }

        // Méthode GET : afficher les posts
        $posts = Post::all();
        return view('index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'postTitle' => 'required|string|max:255',
            'postContent' => 'required|string',
        ]);

        // Création du post
        Post::create([
            'title' => $validated['postTitle'],
            'content' => $validated['postContent'],
            'user_id' => Auth::id(), // Si vous avez l'authentification
        ]);

        return redirect()->route('index')->with('success', 'Post créé avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
