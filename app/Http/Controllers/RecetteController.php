<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use App\Models\Patient;
use App\Models\Personnel;
use Illuminate\Http\Request;

class RecetteController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $recettes = Recette::with(['patient', 'personnel'])
            ->when($search, function ($query) use ($search) {
                $query->where('description', 'LIKE', "%$search%")
                      ->orWhereHas('patient', fn($q) => $q->where('nom', 'LIKE', "%$search%"))
                      ->orWhereHas('personnel', fn($q) => $q->where('nom', 'LIKE', "%$search%"));
            })
            ->latest()
            ->paginate(10);

        return view('recettes.index', compact('recettes', 'search'));
    }

    public function create()
    {
        $patients = Patient::all();
        $personnels = Personnel::all();
        return view('recettes.create', compact('patients', 'personnels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required',
            'montant' => 'required|numeric',
            'date' => 'required|date',
            'patient_id' => 'required|exists:patients,id',
        ]);

        Recette::create($request->all());
        return redirect()->route('recettes.index')->with('success', 'Recette enregistrée.');
    }

    public function show(Recette $recette)
    {
        return view('recettes.show', compact('recette'));
    }

    public function edit(Recette $recette)
    {
        $patients = Patient::all();
        $personnels = Personnel::all();
        return view('recettes.edit', compact('recette', 'patients', 'personnels'));
    }

    public function update(Request $request, Recette $recette)
    {
        $request->validate([
            'description' => 'required',
            'montant' => 'required|numeric',
            'date' => 'required|date',
            'patient_id' => 'required|exists:patients,id',
        ]);

        $recette->update($request->all());
        return redirect()->route('recettes.index')->with('success', 'Mise à jour réussie.');
    }

    public function destroy(Recette $recette)
    {
        $recette->delete();
        return redirect()->route('recettes.index')->with('success', 'Recette supprimée.');
    }
}
