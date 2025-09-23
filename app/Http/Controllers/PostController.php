<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // Menampilkan berita di halaman utama
    public function index()
    {
        $featuredPosts = Post::latest()->take(3)->get();
        $posts = Post::latest()->skip(3)->paginate(10);
        $categories = Post::select('category')->distinct()->get();

        return view('welcome', compact('featuredPosts', 'posts', 'categories'));
    }

    // Menampilkan detail berita
    public function show($id)
    {
        $post = Post::findOrFail($id);
        $relatedPosts = Post::where('category', $post->category)
                            ->where('id', '!=', $post->id)
                            ->inRandomOrder()
                            ->take(4)
                            ->get();

        return view('berita.show', compact('post', 'relatedPosts'));
    }

    // Menampilkan berita berdasarkan kategori
    public function byCategory($category)
    {
        $posts = Post::where('category', $category)->paginate(10);
        return view('category', compact('posts', 'category'));
    }
}