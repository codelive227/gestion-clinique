<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use App\Models\Depense;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class RapportController extends Controller
{
    /**
     * Rapport mensuel
     */
    public function mensuel(Request $request)
    {
        // Le mois + année sélectionnés ou par défaut le mois actuel
        $mois = $request->input('mois', now()->month);
        $annee = $request->input('annee', now()->year);

        $recettes = Recette::whereMonth('date', $mois)
                    ->whereYear('date', $annee)
                    ->sum('montant');

        $depenses = Depense::whereMonth('date', $mois)
                    ->whereYear('date', $annee)
                    ->sum('montant');

        $benefice = $recettes - $depenses;

        return view('rapports.mensuel', compact('recettes', 'depenses', 'benefice', 'mois', 'annee'));
    }

    /**
     * Rapport annuel
     */
    public function annuel(Request $request)
    {
        $annee = $request->input('annee', now()->year);

        $recettes = Recette::whereYear('date', $annee)->sum('montant');
        $depenses = Depense::whereYear('date', $annee)->sum('montant');
        $benefice = $recettes - $depenses;

        return view('rapports.annuel', compact('recettes', 'depenses', 'benefice', 'annee'));
    }

    /**
     * Télécharger PDF mensuel
     */
    public function mensuelPDF($mois, $annee)
    {
        $recettes = Recette::whereMonth('date', $mois)->whereYear('date', $annee)->sum('montant');
        $depenses = Depense::whereMonth('date', $mois)->whereYear('date', $annee)->sum('montant');
        $benefice = $recettes - $depenses;

        $pdf = PDF::loadView('rapports.mensuel-pdf', compact('mois','annee','recettes','depenses','benefice'))
                    ->setPaper('A4', 'portrait');

        return $pdf->download("rapport_mensuel_{$mois}_{$annee}.pdf");
    }

    /**
     * Télécharger PDF annuel
     */
    public function annuelPDF($annee)
    {
        $recettes = Recette::whereYear('date', $annee)->sum('montant');
        $depenses = Depense::whereYear('date', $annee)->sum('montant');
        $benefice = $recettes - $depenses;

        $pdf = PDF::loadView('rapports.annuel-pdf', compact('annee','recettes','depenses','benefice'))
                    ->setPaper('A4', 'portrait');

        return $pdf->download("rapport_annuel_{$annee}.pdf");
    }
}
