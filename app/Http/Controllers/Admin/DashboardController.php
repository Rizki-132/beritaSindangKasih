<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Exports\PostsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();
        return view('admin.dashboard', compact('posts'));
    }

     public function tabelnews()
    {
        $posts = Post::latest()->get();
        return view('admin.posts.tabelnews', compact('posts'));
    }


    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('berita', 'google');
        }

        Post::create([
            'title' => $request->title,
            'image' => $imagePath,
            'category' => $request->category,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Berita berhasil diunggah!');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('google')->delete($post->image);
            }
            $imagePath = $request->file('image')->store('berita', 'google');
            $post->image = $imagePath;
        }

        $post->title = $request->title;
        $post->category = $request->category;
        $post->content = $request->content;
        $post->save();

        return redirect()->route('admin.dashboard')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('google')->delete($post->image);
        }
        $post->delete();

        return back()->with('success', 'Berita berhasil dihapus!');
    }

    public function exportExcel()
    {
        return Excel::download(new PostsExport, 'berita.xlsx');
    }

    public function exportPdf()
    {
        $posts = Post::all();
        $pdf = PDF::loadView('admin.posts.pdf', compact('posts'));
        return $pdf->download('berita.pdf');
    }
}
