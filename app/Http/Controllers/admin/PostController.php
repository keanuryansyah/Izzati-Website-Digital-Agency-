<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();
        return view('pages.admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('pages.admin.posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'content' => 'required'
        ]);

        $path = $request->file('thumbnail')->store('posts', 'public');

        Post::create([
            'title' => $request->title,
            'thumbnail' => $path,
            'content' => $request->content,
        ]);

        return redirect()->route('posts.index')->with('success', 'Artikel berhasil dipublish!');
    }

    public function edit(Post $post)
    {
        return view('pages.admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|max:255',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'content' => 'required'
        ]);

        if ($request->hasFile('thumbnail')) {
            // Hapus file lama agar tidak menumpuk
            if ($post->thumbnail) Storage::disk('public')->delete($post->thumbnail);
            $post->thumbnail = $request->file('thumbnail')->store('posts', 'public');
        }

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);
        $post->save();

        return redirect()->route('posts.index')->with('success', 'Artikel berhasil diupdate!');
    }

    public function destroy(Post $post)
    {
        if ($post->thumbnail) Storage::disk('public')->delete($post->thumbnail);
        $post->delete();
        return back()->with('success', 'Artikel berhasil dihapus!');
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $fileName = time() . '_' . $file->getClientOriginalName();

            // Simpan file ke folder public/posts/content
            $file->storeAs('posts/content', $fileName, 'public');

            $url = asset('storage/posts/content/' . $fileName);

            return response()->json([
                'uploaded' => true,
                'url' => $url
            ]);
        }

        return response()->json(['uploaded' => false, 'error' => ['message' => 'Gagal upload gambar.']]);
    }
}
