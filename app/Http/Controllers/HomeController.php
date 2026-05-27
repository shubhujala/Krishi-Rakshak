<?php

namespace App\Http\Controllers;

use App\Models\AdvisoryPost;
use App\Models\Crop;
use App\Models\Pest;

class HomeController extends Controller
{
    public function index()
    {
        $totalCrops    = Crop::count();
        $totalPests    = Pest::count();
        $latestPosts   = AdvisoryPost::latest('published_at')->take(3)->get();
        $crops         = Crop::withCount('pests')->take(6)->get();

        return view('home', compact('totalCrops', 'totalPests', 'latestPosts', 'crops'));
    }
}
