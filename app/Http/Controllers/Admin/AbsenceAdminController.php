<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\Etudiant;
use App\Models\Enseignant;
use App\Models\Element;
use App\Models\Module;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Justification;
use App\Models\Reclamation;
use Illuminate\Http\Request;

class AbsenceAdminController extends Controller
{
    // Page saisie des absences
    public function saisie()
    {
        $filieres = Filiere::orderBy('intitule')->get();
        return view('admin.absences.saisie', compact('filieres'));
    }

    // API : retourner les niveaux selon la filière
    public function apiNiveaux(Request $request)
    {
        $niveaux = Niveau::where('filiere_id', $request->filiere_id)
            ->orderBy('libelle')->get(['id', 'libelle']);
        return response()->json($niveaux);
    }

    // API : retourner les éléments selon le niveau
    public function apiElements(Request $request)
    {
        $elements = Element::where('niveau_id', $request->niveau_id)
            ->orderBy('titre')->get(['id', 'titre']);
        return response()->json($elements);
    }

    // API : retourner les modules selon le niveau
    public function getModulesByNiveau(Request $request)
    {
        $modules = Module::where('niveau_id', $request->niveau_id)
            ->orderBy('titre')
            ->get(['id', 'titre']);

        return response()->json($modules);
    }

    // Liste toutes les absences
    public function index(Request $request)
    {
        $annee = $request->get('annee', Absence::anneeEnCours());
        $query = Absence::with(['etudiant', 'enseignant', 'justification'])
            ->where('annee_academique', $annee)
            ->orderByDesc('date_absence');

        if ($request->etudiant_id) {
            $query->where('etudiant_id', $request->etudiant_id);
        }
        if ($request->etat) {
            $query->where('etat', $request->etat);
        }

        $absences = $query->paginate(20);
        $annees = Absence::select('annee_academique')->distinct()->pluck('annee_academique');

        return view('admin.absences.index', compact('absences', 'annee', 'annees'));
    }

    // Modifier une absence
    public function update(Request $request, Absence $absence)
    {
        $request->validate([
            'etat'       => 'required|in:justifiee,non_justifiee,annulee',
            'type_seance'=> 'required|in:Cours,TD,TP,Visite',
        ]);

        $absence->update($request->only('etat', 'type_seance'));

        return back()->with('success', 'Absence modifiée avec succès.');
    }

    // Annuler une absence
    public function annuler(Absence $absence)
    {
        $absence->update(['etat' => 'annulee']);
        return back()->with('success', 'Absence annulée.');
    }

    // Valider ou refuser une justification
    public function traiterJustification(Request $request, Justification $justification)
    {
        $request->validate([
            'decision' => 'required|in:acceptee,refusee',
        ]);

        $justification->update(['etat' => $request->decision]);

        if ($request->decision === 'acceptee') {
            $justification->absence->update(['etat' => 'justifiee']);
        }

        return back()->with('success', 'Justification traitée.');
    }

    // Liste des justifications en attente
    public function justifications()
    {
        $justifications = Justification::with(['absence.etudiant', 'absence.element'])
            ->where('etat', 'en_attente')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.justifications.index', compact('justifications'));
    }

    // Liste des réclamations
    public function reclamations()
    {
        $reclamations = Reclamation::with(['absence.etudiant', 'user'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.reclamations.index', compact('reclamations'));
    }

    // Répondre à une réclamation
    public function repondreReclamation(Request $request, Reclamation $reclamation)
    {
        $request->validate([
            'reponse' => 'required|string|max:1000',
        ]);

        $reclamation->update([
            'reponse'    => $request->reponse,
            'etat'       => 'traitee',
            'traite_par' => auth()->id(),
            'traite_at'  => now(),
        ]);

        return back()->with('success', 'Réclamation traitée.');
    }

    // Aperçu saisie — charge les étudiants du niveau
    public function saisiePreview(Request $request)
    {
        $request->validate([
            'module_id'   => 'required|exists:modules,id',
            'type'        => 'required|in:CM,TD,TP',
            'date'        => 'required|date',
            'heure_debut' => 'required',
            'heure_fin'   => 'required|after:heure_debut',
            'niveau_id'   => 'required|exists:niveaux,id',
        ]);

        $module    = Module::findOrFail($request->module_id);
        $niveau    = Niveau::findOrFail($request->niveau_id);
        $etudiants = Etudiant::where('niveau_id', $request->niveau_id)->get();

        return view('admin.absences.saisie-preview', [
            'etudiants'   => $etudiants,
            'module'      => $module,
            'niveau'      => $niveau,
            'type'        => $request->type,
            'date'        => $request->date,
            'heure_debut' => $request->heure_debut,
            'heure_fin'   => $request->heure_fin,
        ]);
    }

    // Confirmer la saisie manuelle
    public function saisieConfirm(Request $request)
    {
        $request->validate([
            'etudiant_ids'=> 'required|array',
            'element_id'  => 'required|exists:elements,id',
            'type_seance' => 'required|in:Cours,TD,TP,Visite',
            'date_absence'=> 'required|date',
        ]);

        $enseignantId = auth()->user()->enseignant_id ?? 1;

        foreach ($request->etudiant_ids as $etudiantId) {
            Absence::create([
                'etudiant_id'     => $etudiantId,
                'enseignant_id'   => $enseignantId,
                'element_id'      => $request->element_id,
                'date_absence'    => $request->date_absence,
                'type_seance'     => $request->type_seance,
                'etat'            => 'non_justifiee',
                'annee_academique'=> Absence::anneeEnCours(),
            ]);
        }

        return redirect()->route('admin.absences.index')
            ->with('success', count($request->etudiant_ids) . ' absence(s) saisies avec succès.');
    }
}