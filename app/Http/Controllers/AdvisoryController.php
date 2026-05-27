<?php

namespace App\Http\Controllers;

use App\Models\AdvisoryPost;

class AdvisoryController extends Controller
{
    public function index()
    {
        $posts = AdvisoryPost::latest('published_at')->get();
        return view('advisory.index', compact('posts'));
    }

    public function show($id)
    {
        $post = AdvisoryPost::findOrFail($id);
        return view('advisory.show', compact('post'));
    }
}
