<?php

namespace App\Http\Controllers;

use App\Models\Depense;
use App\Models\Fournisseur;
use App\Models\Personnel;
use Illuminate\Http\Request;

class DepenseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $depenses = Depense::with(['fournisseur', 'personnel'])
            ->when($search, function ($query) use ($search) {
                $query->where('description', 'LIKE', "%$search%")
                      ->orWhere('type', 'LIKE', "%$search%")
                      ->orWhereHas('fournisseur', fn($q) => $q->where('nom', 'LIKE', "%$search%"))
                      ->orWhereHas('personnel', fn($q) => $q->where('nom', 'LIKE', "%$search%"));
            })
            ->latest()
            ->paginate(10);

        return view('depenses.index', compact('depenses', 'search'));
    }

    public function create()
    {
        $fournisseurs = Fournisseur::all();
        $personnels = Personnel::all();
        return view('depenses.create', compact('fournisseurs', 'personnels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'montant' => 'required|numeric|min:0',
            'date' => 'required|date',
            'type' => 'required|in:salaire,achat,entretien,autre',
            'personnel_id' => 'nullable|exists:personnels,id',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
        ]);

        $data = $request->all();

        if ($data['type'] === 'salaire') {
            $data['fournisseur_id'] = null;
        } else if (in_array($data['type'], ['achat','entretien'])) {
            $data['personnel_id'] = null;
        } else {
            $data['personnel_id'] = null;
            $data['fournisseur_id'] = null;
        }

        Depense::create($data);

        return redirect()->route('depenses.index')->with('success', 'Dépense enregistrée.');
    }

    public function edit(Depense $depense)
    {
        $fournisseurs = Fournisseur::all();
        $personnels = Personnel::all();
        return view('depenses.edit', compact('depense', 'fournisseurs', 'personnels'));
    }

    public function update(Request $request, Depense $depense)
    {
        $request->validate([
            'description' => 'required|string',
            'montant' => 'required|numeric|min:0',
            'date' => 'required|date',
            'type' => 'required|in:salaire,achat,entretien,autre',
            'personnel_id' => 'nullable|exists:personnels,id',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
        ]);

        $data = $request->all();

        if ($data['type'] === 'salaire') {
            $data['fournisseur_id'] = null;
        } else if (in_array($data['type'], ['achat','entretien'])) {
            $data['personnel_id'] = null;
        } else {
            $data['personnel_id'] = null;
            $data['fournisseur_id'] = null;
        }

        $depense->update($data);

        return redirect()->route('depenses.index')->with('success', 'Dépense mise à jour.');
    }

    public function destroy(Depense $depense)
    {
        $depense->delete();
        return redirect()->route('depenses.index')->with('success', 'Dépense supprimée.');
    }

    // === SHOW ===
    public function show(Depense $depense)
    {
        $depense->load(['personnel', 'fournisseur']); // charger les relations
        return view('depenses.show', compact('depense'));
    }
}
