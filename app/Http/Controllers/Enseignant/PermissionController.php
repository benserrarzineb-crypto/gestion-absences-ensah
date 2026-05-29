<?php

namespace App\Http\Controllers\Enseignant;

use App\Http\Controllers\Controller;
use App\Models\DemandePermission;
use App\Models\NotificationApp;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $enseignantId = auth()->user()->enseignant_id;

        $demandes = DemandePermission::with('etudiant')
            ->where('enseignant_id', $enseignantId)
            ->where('etat', 'en_attente')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('enseignant.permissions.index', compact('demandes'));
    }

    public function traiter(Request $request, DemandePermission $permission)
    {
        $request->validate(['decision' => 'required|in:acceptee,refusee']);

        $permission->update([
            'etat'      => $request->decision,
            'reponse'   => $request->reponse,
            'traite_at' => now(),
        ]);

        $etudiantUser = \App\Models\User::where('etudiant_id', $permission->etudiant_id)->first();
        if ($etudiantUser) {
            NotificationApp::create([
                'user_id' => $etudiantUser->id,
                'message' => 'Votre demande de permission a été ' . $request->decision . '.',
                'lu'      => 0,
            ]);
        }

        return back()->with('success', 'Demande traitée.');
    }
}