<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Enseignant;
use App\Models\ConnexionLog;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CompteController extends Controller
{
    public function index()
    {
        $users = User::with(['etudiant', 'enseignant'])->paginate(15);
        return view('admin.comptes.index', compact('users'));
    }

    public function create()
    {
        return view('admin.comptes.create');
    }

    public function rechercherEtudiant(Request $request)
    {
        $etudiant = Etudiant::where('massar', $request->massar)->first();
        if (!$etudiant) {
            return response()->json(['error' => 'Étudiant non trouvé'], 404);
        }

        // ✅ FIX : Vérifier si un compte existe déjà
        if (User::where('email', $etudiant->email)->exists()) {
            return response()->json(['error' => 'Un compte existe déjà pour cet étudiant'], 409);
        }

        return response()->json($etudiant);
    }

    public function rechercherEnseignant(Request $request)
    {
        $enseignant = Enseignant::where('cin', $request->cin)->first();
        if (!$enseignant) {
            return response()->json(['error' => 'Enseignant non trouvé'], 404);
        }

        // ✅ FIX : Vérifier si un compte existe déjà
        if (User::where('email', $enseignant->email)->exists()) {
            return response()->json(['error' => 'Un compte existe déjà pour cet enseignant'], 409);
        }

        return response()->json($enseignant);
    }

    public function store(Request $request)
    {
        $request->validate([
            'role'        => 'required|in:etudiant,enseignant',
            'personne_id' => 'required|integer',
        ]);

        if ($request->role === 'etudiant') {
            $personne = Etudiant::findOrFail($request->personne_id);
        } else {
            $personne = Enseignant::findOrFail($request->personne_id);
        }

        // ✅ FIX : Vérifier doublon email avant création
        if (User::where('email', $personne->email)->exists()) {
            return back()->with('error', 'Un compte existe déjà pour cette personne.');
        }

        $base = Str::slug($personne->prenom_fr . $personne->nom_fr, '');
        $login = $base;
        $i = 1;
        while (User::where('name', $login)->exists()) {
            $login = $base . $i;
            $i++;
        }

        $motDePasse = Str::random(10);

        $user = User::create([
            'name'         => $login,
            'email'        => $personne->email,
            'password'     => Hash::make($motDePasse),
            'role'         => $request->role,
            'enabled'      => 1,
            'locked'       => 0,
            'etudiant_id'  => $request->role === 'etudiant' ? $personne->id : null,
            'enseignant_id'=> $request->role === 'enseignant' ? $personne->id : null,
        ]);

        return redirect()->route('admin.comptes.index')
            ->with('success', "Compte créé ! Login : {$login} | Mot de passe : {$motDePasse}");
    }

    // ✅ FIX : Empêcher l'admin de se désactiver lui-même
    public function toggleEnabled(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user->update(['enabled' => !$user->enabled]);
        $etat = $user->enabled ? 'activé' : 'désactivé';
        return back()->with('success', "Compte {$etat} avec succès.");
    }

    public function resetPassword(User $user)
    {
        // ✅ FIX : Empêcher reset de son propre MDP depuis ici
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Utilisez votre profil pour changer votre propre mot de passe.');
        }

        $nouveauMdp = Str::random(10);
        $user->update(['password' => Hash::make($nouveauMdp)]);
        return back()->with('success', "Nouveau mot de passe pour {$user->name} : {$nouveauMdp}");
    }

    public function changeRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:admin,enseignant,etudiant']);

        // ✅ FIX : Empêcher l'admin de changer son propre rôle
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }

        $user->update(['role' => $request->role]);
        return back()->with('success', 'Rôle modifié avec succès.');
    }

    public function logsConnexions()
    {
        $logs = ConnexionLog::with('user')->orderByDesc('connected_at')->paginate(20);
        return view('admin.logs.connexions', compact('logs'));
    }

    public function logsActions(User $user)
    {
        $logs = ActionLog::where('user_id', $user->id)->orderByDesc('visited_at')->paginate(20);
        return view('admin.logs.actions', compact('logs', 'user'));
    }
}