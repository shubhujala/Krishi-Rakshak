<?php

namespace App\Http\Controllers;

use App\Models\AdvisoryPost;
use App\Models\Crop;
use App\Models\Management;
use App\Models\Pest;
use App\Models\Query;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Access denied. Admins only.');
        }
        return null;
    }

    public function dashboard()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $totalCrops    = Crop::count();
        $totalPests    = Pest::count();
        $totalQueries  = Query::count();
        $pendingQueries = Query::where('status', 'pending')->count();
        $totalAdvisory = AdvisoryPost::count();

        return view('admin.dashboard', compact(
            'totalCrops', 'totalPests', 'totalQueries', 'pendingQueries', 'totalAdvisory'
        ));
    }

    // ─── CROPS ────────────────────────────────────────────

    public function crops()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $crops = Crop::withCount('pests')->get();
        return view('admin.crops', compact('crops'));
    }

    public function createCrop()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        return view('admin.crop-form', ['crop' => null]);
    }

    public function storeCrop(Request $request)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $request->validate([
            'name_en'         => 'required|string|max:255',
            'name_hi'         => 'required|string|max:255',
            'name_pa'         => 'required|string|max:255',
            'description_en'  => 'nullable|string',
            'description_hi'  => 'nullable|string',
            'description_pa'  => 'nullable|string',
            'image'           => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('crops', 'public');
        }

        Crop::create([
            'name_en'        => $request->name_en,
            'name_hi'        => $request->name_hi,
            'name_pa'        => $request->name_pa,
            'description_en' => $request->description_en,
            'description_hi' => $request->description_hi,
            'description_pa' => $request->description_pa,
            'image'          => $imagePath,
        ]);

        return redirect('/admin/crops')->with('success', 'Crop added successfully!');
    }

    public function editCrop($id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $crop = Crop::findOrFail($id);
        return view('admin.crop-form', compact('crop'));
    }

    public function updateCrop(Request $request, $id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $crop = Crop::findOrFail($id);

        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_hi' => 'required|string|max:255',
            'name_pa' => 'required|string|max:255',
            'image'   => 'nullable|image|max:2048',
        ]);

        $imagePath = $crop->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('crops', 'public');
        }

        $crop->update([
            'name_en'        => $request->name_en,
            'name_hi'        => $request->name_hi,
            'name_pa'        => $request->name_pa,
            'description_en' => $request->description_en,
            'description_hi' => $request->description_hi,
            'description_pa' => $request->description_pa,
            'image'          => $imagePath,
        ]);

        return redirect('/admin/crops')->with('success', 'Crop updated successfully!');
    }

    public function deleteCrop($id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        Crop::findOrFail($id)->delete();
        return redirect('/admin/crops')->with('success', 'Crop deleted successfully!');
    }

    // ─── PESTS ────────────────────────────────────────────

    public function pests()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $pests = Pest::with('crop')->get();
        return view('admin.pests', compact('pests'));
    }

    public function createPest()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $crops = Crop::all();
        return view('admin.pest-form', ['pest' => null, 'crops' => $crops]);
    }

    public function storePest(Request $request)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $request->validate([
            'crop_id'        => 'required|exists:crops,id',
            'name_en'        => 'required|string|max:255',
            'name_hi'        => 'required|string|max:255',
            'name_pa'        => 'required|string|max:255',
            'scientific_name'=> 'nullable|string|max:255',
            'severity'       => 'required|in:low,medium,high',
            'image'          => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('pests', 'public');
        }

        $pest = Pest::create([
            'crop_id'        => $request->crop_id,
            'name_en'        => $request->name_en,
            'name_hi'        => $request->name_hi,
            'name_pa'        => $request->name_pa,
            'scientific_name'=> $request->scientific_name,
            'description_en' => $request->description_en,
            'description_hi' => $request->description_hi,
            'description_pa' => $request->description_pa,
            'symptoms_en'    => $request->symptoms_en,
            'symptoms_hi'    => $request->symptoms_hi,
            'symptoms_pa'    => $request->symptoms_pa,
            'image'          => $imagePath,
            'severity'       => $request->severity,
        ]);

        // Store management methods if provided
        foreach (['chemical', 'biological', 'cultural'] as $type) {
            if ($request->filled("rec_en_$type")) {
                Management::create([
                    'pest_id'           => $pest->id,
                    'method_type'       => $type,
                    'recommendation_en' => $request->input("rec_en_$type"),
                    'recommendation_hi' => $request->input("rec_hi_$type", ''),
                    'recommendation_pa' => $request->input("rec_pa_$type", ''),
                    'dosage'            => $request->input("dosage_$type"),
                    'precautions_en'    => $request->input("prec_en_$type"),
                    'precautions_hi'    => $request->input("prec_hi_$type"),
                    'precautions_pa'    => $request->input("prec_pa_$type"),
                ]);
            }
        }

        return redirect('/admin/pests')->with('success', 'Pest added successfully!');
    }

    // ─── ADVISORY ─────────────────────────────────────────

    public function advisory()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $posts = AdvisoryPost::latest()->get();
        return view('admin.advisory', compact('posts'));
    }

    public function storeAdvisory(Request $request)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $request->validate([
            'title_en'   => 'required|string|max:255',
            'title_hi'   => 'required|string|max:255',
            'title_pa'   => 'required|string|max:255',
            'content_en' => 'required|string',
            'content_hi' => 'required|string',
            'content_pa' => 'required|string',
            'image'      => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('advisory', 'public');
        }

        AdvisoryPost::create([
            'title_en'     => $request->title_en,
            'title_hi'     => $request->title_hi,
            'title_pa'     => $request->title_pa,
            'content_en'   => $request->content_en,
            'content_hi'   => $request->content_hi,
            'content_pa'   => $request->content_pa,
            'image'        => $imagePath,
            'published_at' => now(),
        ]);

        return redirect('/admin/advisory')->with('success', 'Advisory post added successfully!');
    }

    // ─── QUERIES ──────────────────────────────────────────

    public function queries()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $queries = Query::with(['user', 'crop'])->latest()->get();
        return view('admin.queries', compact('queries'));
    }

    public function replyQuery(Request $request, $id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $request->validate([
            'admin_reply' => 'required|string|min:5',
        ]);

        $query = Query::findOrFail($id);
        $query->update([
            'admin_reply' => $request->admin_reply,
            'status'      => 'answered',
        ]);

        return redirect('/admin/queries')->with('success', 'Reply sent successfully!');
    }
}
