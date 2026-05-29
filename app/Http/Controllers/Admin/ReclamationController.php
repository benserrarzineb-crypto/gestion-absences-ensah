<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reclamation;
use Illuminate\Http\Request;

class ReclamationController extends Controller
{
    public function index()
    {
        $reclamations = Reclamation::with(['absence.etudiant'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.reclamations.index', compact('reclamations'));
    }

    public function repondre(Request $request, Reclamation $reclamation)
    {
        $request->validate(['reponse' => 'required|string|max:1000']);

        $reclamation->update([
            'reponse'    => $request->reponse,
            'etat'       => 'traitee',
            'traite_par' => auth()->id(),
            'traite_at'  => now(),
        ]);

        return back()->with('success', 'Réclamation traitée.');
    }
}