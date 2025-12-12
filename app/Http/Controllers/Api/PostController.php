<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller; // Pastikan import Controller yang benar
use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        // Menampilkan semua post beserta user pembuatnya
        return Post::with('user')->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        // Membuat post baru yang dikaitkan dengan user yang sedang login
        $post = $request->user()->posts()->create($validated);

        return response()->json($post, 201);
    }

    public function show(Post $post)
    {
        return $post;
    }

    public function update(Request $request, Post $post)
    {
        $user = $request->user();

        // Authorization sederhana:
        // Jika user ID tidak sama dengan pemilik post DAN user bukan admin, tolak akses 
        if ($user->id !== $post->user_id && $user->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $post->update($request->only(['title', 'content']));
        return $post;
    }

    public function destroy(Request $request, Post $post)
    {
        $user = $request->user();

        // Authorization sederhana:
        // Jika user ID tidak sama dengan pemilik post DAN user bukan admin, tolak akses 
        if ($user->id !== $post->user_id && $user->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $post->delete();
        return response()->json(['message' => 'Deleted']);
    }
}