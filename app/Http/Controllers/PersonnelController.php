<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use Illuminate\Http\Request;
use Spatie\FlareClient\View;

class PersonnelController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $personnels = Personnel::when($search, function ($query) use ($search) {
            $query->where('nom', 'LIKE', "%$search%")
                  ->orWhere('prenom', 'LIKE', "%$search%");
        })
        ->latest()
        ->paginate(10);

        return view('personnels.index', compact('personnels', 'search'));
    }

    public function create()
    {
        return view('personnels.create');
    }

    public function show(Personnel $personnel)

    {
        return View('personnels.show', compact('personnel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'poste' => 'required',
        ]);

        Personnel::create($request->all());
        return redirect()->route('personnels.index')->with('success', 'Personnel ajouté.');
    }

    public function edit(Personnel $personnel)
    {
        return view('personnels.edit', compact('personnel'));
    }

    public function update(Request $request, Personnel $personnel)
    {
        $personnel->update($request->all());
        return redirect()->route('personnels.index')->with('success', 'Mise à jour réussie.');
    }

    public function destroy(Personnel $personnel)
    {
        $personnel->delete();
        return redirect()->route('personnels.index')->with('success', 'Personnel supprimé.');
    }
}
