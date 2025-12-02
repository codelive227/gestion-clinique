<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $fournisseurs = Fournisseur::when($search, function ($query) use ($search) {
            $query->where('nom', 'LIKE', "%$search%")
                  ->orWhere('telephone', 'LIKE', "%$search%");
        })
        ->latest()
        ->paginate(10);

        return view('fournisseurs.index', compact('fournisseurs', 'search'));
    }

    public function create()
    {
        return view('fournisseurs.create');
    }

    public function show(Fournisseur $fournisseur)
    {
        return view('fournisseurs.show', compact('fournisseur'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'telephone' => 'required',
        ]);

        Fournisseur::create($request->all());
        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur ajouté.');
    }

    public function edit(Fournisseur $fournisseur)
    {
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        $fournisseur->update($request->all());
        return redirect()->route('fournisseurs.index')->with('success', 'Mise à jour réussie.');
    }

    public function destroy(Fournisseur $fournisseur)
    {
        $fournisseur->delete();
        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur supprimé.');
    }
}
