<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\File;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $posts = Post::all();
        return view('post.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            ['title' => 'required|string|max:255',
                    'content' => 'required|string|max:255',
                    'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                ],
            ['title.required' => 'Title tidak boleh kosong',
                    'content.required' => 'Content tidak boleh kosong',
                    'cover.required' => 'Cover tidak boleh kosong',]
        );

        $posts          = new Post;
        $posts->title   = $request->title;
        $posts->content = $request->content;
        if ($request->hasFile('cover')) {
            $img       = $request->file('cover');
            $name      = $img->getClientOriginalName();
            $img->move('image/post/', $name);
            $posts->cover = $name;
        }
        $posts->save();

        session()->flash('success', 'Data berhasil disimpan');
        return redirect()->route('post.index');     
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::findOrFail($id);
        return view('post.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::findOrFail($id);
        return view('post.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post           = Post::findOrFail($id);
        $post->title    = $request->title;
        $post->content  = $request->content;
        if ($request->hasFile('cover')) {
            $img       = $request->file('cover');
            $name      = $img->getClientOriginalName();
            $img->move('image/post/', $name);
            $post->cover = $name;
        }
        $post->save();

        session()->flash('success', 'Data berhasil diupdate');
        return redirect()->route('post.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        if ($post->cover) {
            $filePath = public_path('image/post/' . $post->cover);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $post->delete();

        return redirect()->route('post.index')->with('success', 'Data berhasil dihapus');
    }
}
