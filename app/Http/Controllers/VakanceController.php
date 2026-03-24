<?php

namespace App\Http\Controllers;

use App\Models\Vakance;
use Illuminate\Http\Request;

class VakanceController extends Controller
{
    /**
     * Parāda visas vakances
     */
    public function index()
    {
        $vakances = Vakance::all(); // paņem visas no DB
        return view('darbs.index', compact('vakances'));
    }

    /**
     * Parāda formu jaunas vakances izveidei
     */
    public function create()
    {
        return view('darbs.create'); // Blade forma
    }

    /**
     * Saglabā jaunu vakanci
     */
    public function store(Request $request)
    {
        // Validācija
        $request->validate([
            'nosaukums' => 'required|string|max:255',
            'apraksts' => 'required|string',
            'nozare' => 'required|string|max:255',
            'alga' => 'required|numeric',
        ]);

        // Paņem tikai nepieciešamos laukus
        $data = $request->only(['nosaukums', 'apraksts', 'nozare', 'alga']);

        // Pievieno lietotāja ID (kurš izveidoja vakanci)
        $data['user_id'] = auth()->id();

        // Saglabā DB
        Vakance::create($data);

        return redirect()->route('vakances.index')
            ->with('success', 'Vakance pievienota!');
    }

    /**
     * Parāda vienu vakanci
     */
    public function show(string $id)
    {
        $vakance = Vakance::findOrFail($id); // ja nav → 404
        return view('darbs.show', compact('vakance'));
    }

    /**
     * Parāda tikai admina izveidotās vakances
     */
    public function mine()
    {
        // Tikai admin drīkst redzēt
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Atlasa tikai šī lietotāja vakances
        $vakances = Vakance::where('user_id', auth()->id())->get();

        return view('darbs.mine', compact('vakances'));
    }

    /**
     * Parāda edit formu
     */
    public function edit(Vakance $vakance)
    {
        // Tikai īpašnieks drīkst rediģēt
        if (auth()->id() !== $vakance->user_id) {
            abort(403);
        }

        return view('darbs.create', compact('vakance')); // izmanto to pašu formu
    }

    /**
     * Atjaunina vakanci
     */
    public function update(Request $request, string $id)
    {
        $vakance = Vakance::findOrFail($id);

        // Tikai īpašnieks drīkst update
        if (auth()->id() !== $vakance->user_id) {
            abort(403);
        }

        // Validācija
        $validated = $request->validate([
            "nosaukums" => "required|max:255",
            "apraksts" => "required|max:255",
            "nozare" => "required|max:255",
            "alga" => "required|numeric|min:0",
        ]);
        
        // Atjaunina datus
        $vakance->update($validated);

        return redirect("/darbs")
            ->with('success', 'Vakance atjaunināta veiksmīgi!');
    }

    /**
     * Dzēš vakanci
     */
    public function destroy($id)
    {
        $vakance = Vakance::findOrFail($id);

        // Tikai īpašnieks drīkst dzēst
        if (auth()->id() !== $vakance->user_id) {
            abort(403);
        }

        $vakance->delete();

        return redirect("/darbs")
            ->with('success', 'Vakance dzēsta veiksmīgi!');
    }
}