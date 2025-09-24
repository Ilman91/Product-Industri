<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    public function tampil()
    {
        $post = Post::all();
        return view('halaman-post2', compact('post'));
    }
}
