<?php

namespace App\Http\Controllers;
use App\Data\DummyPosts;

use Illuminate\Http\Request;

class BlogpostController extends Controller
{
    public function index() {
        $posts = DummyPosts::all();

        return view('pages.blog-archive', compact('posts'));

    }
}
