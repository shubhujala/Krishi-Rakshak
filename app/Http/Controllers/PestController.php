<?php

namespace App\Http\Controllers;

use App\Models\Pest;
use Illuminate\Http\Request;

class PestController extends Controller
{
    public function index(Request $request)
    {
        $query = Pest::with('crop');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%$search%")
                  ->orWhere('name_hi', 'like', "%$search%")
                  ->orWhere('name_pa', 'like', "%$search%")
                  ->orWhere('scientific_name', 'like', "%$search%");
            });
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        $pests = $query->get();
        return view('pests.index', compact('pests'));
    }

    public function show($id)
    {
        $pest = Pest::with(['crop', 'management'])->findOrFail($id);

        $chemical   = $pest->management->where('method_type', 'chemical');
        $biological = $pest->management->where('method_type', 'biological');
        $cultural   = $pest->management->where('method_type', 'cultural');

        return view('pests.show', compact('pest', 'chemical', 'biological', 'cultural'));
    }
}
