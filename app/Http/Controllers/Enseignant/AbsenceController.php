<?php

namespace App\Http\Controllers\Enseignant;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\Etudiant;
use App\Models\Element;
use App\Models\DemandePermission;
use App\Models\NotificationApp;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    // Formulaire saisie absence
    public function saisieForm()
    {
        $elements = Element::with('module')->get();
        return view('enseignant.absences.saisie', compact('elements'));
    }

    // Enregistrer les absences
    public function store(Request $request)
    {
        $request->validate([
            'element_id'   => 'required|exists:elements,id',
            'type_seance'  => 'required|in:Cours,TD,TP,Visite',
            'date_absence' => 'required|date',
            'etudiant_ids' => 'required|array|min:1',
        ]);

        $enseignantId = auth()->user()->enseignant_id;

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

        return back()->with('success', count($request->etudiant_ids) . ' absence(s) enregistrée(s).');
    }

    // Annuler une absence (selon seuil configurable)
    public function annuler(Absence $absence)
    {
        $seuil = config('app.seuil_annulation_heures', 48);
        $diffHeures = now()->diffInHours($absence->date_absence);

        if ($diffHeures > $seuil) {
            return back()->with('error', "Annulation impossible : délai de {$seuil}h dépassé.");
        }

        // Vérifier que c'est bien l'enseignant qui a marqué l'absence
        if ($absence->enseignant_id !== auth()->user()->enseignant_id) {
            return back()->with('error', 'Non autorisé.');
        }

        $absence->update(['etat' => 'annulee']);
        return back()->with('success', 'Absence annulée avec succès.');
    }

    // Fiche absence d'un étudiant
    public function ficheEtudiant(Request $request)
    {
        $etudiant = null;
        $absences = collect();

        if ($request->massar) {
            $etudiant = Etudiant::where('massar', $request->massar)->first();
            if ($etudiant) {
                $absences = Absence::with('element')
                    ->where('etudiant_id', $etudiant->id)
                    ->where('annee_academique', Absence::anneeEnCours())
                    ->orderByDesc('date_absence')
                    ->get();
            }
        }

        return view('enseignant.etudiants.fiche', compact('etudiant', 'absences'));
    }

    // Liste des demandes de permission
    public function permissions()
    {
        $enseignantId = auth()->user()->enseignant_id;

        $demandes = DemandePermission::with('etudiant')
            ->where('enseignant_id', $enseignantId)
            ->where('etat', 'en_attente')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('enseignant.permissions.index', compact('demandes'));
    }

    // Traiter une demande de permission
    public function traiterPermission(Request $request, DemandePermission $permission)
    {
        $request->validate([
            'decision' => 'required|in:acceptee,refusee',
        ]);

        $permission->update([
            'etat'      => $request->decision,
            'reponse'   => $request->reponse,
            'traite_at' => now(),
        ]);

        // Envoyer notification à l'étudiant
        $etudiantUser = \App\Models\User::where('etudiant_id', $permission->etudiant_id)->first();
        if ($etudiantUser) {
            NotificationApp::create([
                'user_id' => $etudiantUser->id,
                'message' => 'Votre demande de permission a été ' . $request->decision . '.',
                'lu'      => 0,
            ]);
        }

        return back()->with('success', 'Demande traitée et étudiant notifié.');
    }
}