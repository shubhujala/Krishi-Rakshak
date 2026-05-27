<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use Illuminate\Http\Request;

class CropController extends Controller
{
    public function index()
    {
        $crops = Crop::withCount('pests')->get();
        return view('crops.index', compact('crops'));
    }

    public function show($id)
    {
        $crop  = Crop::with('pests')->findOrFail($id);
        $pests = $crop->pests;
        return view('crops.show', compact('crop', 'pests'));
    }
}
