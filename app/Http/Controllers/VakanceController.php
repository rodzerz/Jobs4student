<?php

namespace App\Http\Controllers;

use App\Models\Vakance;
use Illuminate\Http\Request;

class VakanceController extends Controller
{
   public function index(Request $request)
{
    $query = Vakance::query();

    // 🔍 SEARCH
    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->where('nosaukums', 'like', '%' . $request->search . '%')
              ->orWhere('apraksts', 'like', '%' . $request->search . '%')
              ->orWhere('nozare', 'like', '%' . $request->search . '%');
        });
    }

    // 🔽 SORT
    switch ($request->sort) {
        case 'newest':
            $query->orderBy('created_at', 'desc');
            break;

        case 'oldest':
            $query->orderBy('created_at', 'asc');
            break;

        case 'salary_high':
            $query->orderBy('alga', 'desc');
            break;

        case 'salary_low':
            $query->orderBy('alga', 'asc');
            break;

        default:
            $query->orderBy('created_at', 'desc');
            break;
    }

    $vakances = $query->paginate(9);

    return view('darbs.index', compact('vakances'));
}

    public function create()
    {
        return view('darbs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nosaukums' => 'required|string|max:255',
            'apraksts' => 'required|string',
            'nozare' => 'required|string|max:255',
            'alga' => 'required|numeric',
        ]);

        $data = $request->only(['nosaukums', 'apraksts', 'nozare', 'alga']);
        $data['user_id'] = auth()->id();

        Vakance::create($data);

        return redirect()->route('vakances.index')
            ->with('success', 'Vakance pievienota!');
    }

    public function show(string $id)
    {
        $vakance = Vakance::findOrFail($id);
        return view('darbs.show', compact('vakance'));
    }

    public function mine()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $vakances = Vakance::where('user_id', auth()->id())->get();

        return view('darbs.mine', compact('vakances'));
    }

    public function edit(Vakance $vakance)
    {
        if (auth()->id() !== $vakance->user_id) {
            abort(403);
        }

        return view('darbs.create', compact('vakance'));
    }

    public function update(Request $request, string $id)
    {
        $vakance = Vakance::findOrFail($id);

        if (auth()->id() !== $vakance->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            "nosaukums" => "required|max:255",
            "apraksts" => "required|max:255",
            "nozare" => "required|max:255",
            "alga" => "required|numeric|min:0",
        ]);

        $vakance->update($validated);

        return redirect("/darbs")
            ->with('success', 'Vakance atjaunināta veiksmīgi!');
    }

    public function destroy($id)
    {
        $vakance = Vakance::findOrFail($id);

        if (auth()->id() !== $vakance->user_id) {
            abort(403);
        }

        $vakance->delete();

        return redirect("/darbs")
            ->with('success', 'Vakance dzēsta veiksmīgi!');
    }
}