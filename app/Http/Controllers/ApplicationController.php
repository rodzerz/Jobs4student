<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Vakance;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function __construct()
    {
        // Nodrošina, ka visām metodēm var piekļūt tikai autorizēti lietotāji
        $this->middleware('auth');
    }

    // Forma, lai pieteiktos vakancei
    public function create($vakanceId)
    {
        // Tikai studenti (role = user) drīkst pieteikties
        if (strtolower(auth()->user()->role) !== 'user') {
            abort(403);
        }

        // Atrod vakanci vai izmet kļūdu, ja neeksistē
        $vakance = Vakance::findOrFail($vakanceId);

        // Pārbauda, vai lietotājs jau ir pieteicies
        $alreadyApplied = Application::where('user_id', auth()->id())
            ->where('vacancy_id', $vakanceId)
            ->exists();

        // Ja jau pieteicies → atgriež ar kļūdu
        if ($alreadyApplied) {
            return redirect()->route('vakances.show', $vakanceId)
                ->with('error', 'Tu jau esi pieteicies šai vakancei.');
        }

        // Atgriež pieteikšanās formu
        return view('applications.create', compact('vakance'));
    }

    // Saglabā pieteikumu datubāzē
    public function store(Request $request, $vakanceId)
    {
        // Tikai studenti drīkst pieteikties
        if (strtolower(auth()->user()->role) !== 'user') {
            abort(403);
        }

        // Atrod vakanci
        $vakance = Vakance::findOrFail($vakanceId);

        // Pārbauda vai jau pieteicies
        $alreadyApplied = Application::where('user_id', auth()->id())
            ->where('vacancy_id', $vakanceId)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'Tu jau esi pieteicies!');
        }

        // Validācija (motivācijas vēstule)
        $validated = $request->validate([
            'cover_letter' => 'required|string|max:3000',
        ]);

        // Izveido jaunu pieteikumu
        Application::create([
            'user_id' => auth()->id(),
            'vacancy_id' => $vakanceId,
            'status' => 'gaida', // sākotnējais statuss
            'cover_letter' => $validated['cover_letter'],
        ]);

        // Pārvirza uz lietotāja pieteikumiem
        return redirect()->route('applications.my')
            ->with('success', 'Pieteikums nosūtīts!');
    }

    // Parāda lietotāja visus pieteikumus
    public function myApplications()
    {
        $applications = auth()->user()
            ->applications()
            ->with('vakance') // pievieno vakances datus
            ->get();

        return view('applications.my', compact('applications'));
    }

    /**
     * Admin: parāda visus pieteikumus uz viņa vakancēm
     */
    public function index()
    {
        // Tikai adminiem pieeja
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $user = auth()->user();

        // Atlasa tikai tos pieteikumus, kas ir uz šī admina vakancēm
        $applications = Application::with(['user', 'vakance'])
            ->whereHas('vakance', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->get();

        return view('applications.index', compact('applications'));
    }

    /**
     * Parāda vienu pieteikumu
     */
    public function show(Application $application)
    {
        $user = auth()->user();

        // Ja nav admin un nav pieteikuma īpašnieks → aizliegts
        if ($user->role !== 'admin' && $user->id !== $application->user_id) {
            abort(403);
        }

        // Ja admin → pārbauda vai vakance pieder viņam
        if ($user->role === 'admin' && $application->vakance->user_id !== $user->id) {
            abort(403);
        }

        // Ielādē saistītos datus
        $application->load(['user', 'vakance']);

        return view('applications.show', compact('application'));
    }

    /**
     * Admin: pieņem vai noraida pieteikumu
     */
    public function decision(Request $request, Application $application)
    {
      
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Validē izvēli
        $validated = $request->validate([
            'decision' => 'required|in:pieņemts,noraidīts',
        ]);

        // Saglabā statusu
        $application->status = $validated['decision'];
        $application->save();

        return redirect()->route('applications.show', $application->id)
            ->with('success', 'Pieteikuma statuss atjaunināts.');
    }
}