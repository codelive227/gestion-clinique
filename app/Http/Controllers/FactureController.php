<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class FactureController extends Controller
{
    public function index(Request $request)
    {
        $query = Facture::with(['consultation.patient', 'reglements'])->latest();

        // 🔍 Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%$search%")
                    ->orWhereHas('consultation.patient', function ($q) use ($search) {
                        $q->where('nom', 'like', "%$search%")
                          ->orWhere('prenom', 'like', "%$search%");
                    });
            });
        }

        // 📊 Filtres
        if ($request->filled('statut')) {
            $query->where('statut_paiement', $request->statut);
        }
        if ($request->filled('mode')) {
            $query->where('mode_paiement', $request->mode);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        // 📈 Statistiques
        $stats = [
            'total' => (clone $query)->count(),
            'montant_total' => (clone $query)->sum('montant'),
            'impayes' => (clone $query)->where('statut_paiement', 'impayé')->count(),
            'partiels' => (clone $query)->where('statut_paiement', 'partiel')->count(),
            'payes' => (clone $query)->where('statut_paiement', 'payé')->count(),
        ];

        // 📄 Pagination
        $factures = $query->paginate(10)->appends($request->query());

        // Calcul du restant pour chaque facture
        foreach ($factures as $facture) {
            $facture->total_regle = $facture->reglements->sum('montant_regle');
            $facture->restant = $facture->montant - $facture->total_regle;
        }

        return view('factures.index', compact('factures', 'stats'));
    }

    public function create()
    {
        $consultations = Consultation::with('patient')->get();
        return view('factures.create', compact('consultations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'consultation_id' => 'required|exists:consultations,id|unique:factures,consultation_id',
            'montant' => 'required|numeric|min:0',
            'mode_paiement' => 'nullable|in:espèce,carte,chèque,virement,mynita,amanata',
            'date_paiement' => 'nullable|date'
        ]);

        // 🔄 Statut par défaut : impayé
        $validated['statut_paiement'] = 'impayé';

        $facture = Facture::create($validated);

        return redirect()->route('factures.index')
            ->with('success', 'Facture créée avec succès !');
    }

   public function show($id)
{
    $facture = Facture::with(['consultation.patient', 'consultation.medecin', 'reglements'])->findOrFail($id);

    // Calcul du total payé
    $totalRegle = $facture->reglements->sum('montant_regle');
    $reste = $facture->montant - $totalRegle;

    return view('factures.show', compact('facture', 'totalRegle', 'reste'));
}


    public function edit(Facture $facture)
    {
        $consultations = Consultation::with('patient')->get();
        return view('factures.edit', compact('facture', 'consultations'));
    }

    public function update(Request $request, Facture $facture)
    {
        $validated = $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'montant' => 'required|numeric|min:0',
            'mode_paiement' => 'nullable|in:espèce,carte,chèque,virement,mynita,amanata',
            'date_paiement' => 'nullable|date'
        ]);

        $facture->update($validated);

        // 🔄 Mise à jour du statut selon les règlements
        $totalRegle = $facture->reglements()->sum('montant_regle');

        if ($totalRegle >= $facture->montant) {
            $facture->statut_paiement = 'payé';
        } elseif ($totalRegle > 0) {
            $facture->statut_paiement = 'partiel';
        } else {
            $facture->statut_paiement = 'impayé';
        }

        $facture->save();

        return redirect()->route('factures.index')
            ->with('success', 'Facture mise à jour avec succès !');
    }

    public function destroy(Facture $facture)
    {
        $facture->delete();
        return redirect()->route('factures.index')
            ->with('success', 'Facture supprimée avec succès !');
    }

    // 📤 Export global en PDF
    public function export(Request $request)
    {
        $query = Facture::with(['consultation.patient', 'reglements']);

        if ($request->filled('export_from')) {
            $query->whereDate('created_at', '>=', $request->export_from);
        }
        if ($request->filled('export_to')) {
            $query->whereDate('created_at', '<=', $request->export_to);
        }
        if ($request->filled('export_statut')) {
            $query->where('statut_paiement', $request->export_statut);
        }

        $factures = $query->get();

        foreach ($factures as $f) {
            $f->setAttribute('total_regle', $f->reglements->sum('montant_regle'));
            $f->setAttribute('restant', $f->montant - $f->getAttribute('total_regle'));
        }

        $pdf = Pdf::loadView('exports.factures_pdf', compact('factures'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Factures_Globales_' . now()->format('Ymd_His') . '.pdf');
    }

    // 📤 Export individuel
    public function exportPdf(Facture $facture)
    {
        $facture->load(['consultation.patient', 'consultation.medecin', 'reglements']);

        $pdf = Pdf::loadView('exports.facture_single_pdf', compact('facture'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Facture_' . $facture->id . '.pdf');
    }
}
