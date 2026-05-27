<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use App\Models\Query;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QueryController extends Controller
{
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login to ask a query.');
        }
        $crops = Crop::all();
        return view('queries.create', compact('crops'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $request->validate([
            'crop_id'     => 'required|exists:crops,id',
            'description' => 'required|string|min:10',
            'image'       => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('queries', 'public');
        }

        Query::create([
            'user_id'     => Auth::id(),
            'crop_id'     => $request->crop_id,
            'description' => $request->description,
            'image'       => $imagePath,
            'status'      => 'pending',
        ]);

        return redirect('/my-queries')->with('success', 'Your query has been submitted successfully!');
    }

    public function myQueries()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        $queries = Query::with('crop')->where('user_id', Auth::id())->latest()->get();
        return view('queries.my-queries', compact('queries'));
    }
}
