<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Justification;
use Illuminate\Http\Request;

class JustificationController extends Controller
{
    public function index()
    {
        $justifications = Justification::with(['absence.etudiant', 'absence.element'])
            ->where('etat', 'en_attente')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.justifications.index', compact('justifications'));
    }

    public function traiter(Request $request, Justification $justification)
    {
        $request->validate(['decision' => 'required|in:acceptee,refusee']);

        $justification->update(['etat' => $request->decision]);

        if ($request->decision === 'acceptee') {
            $justification->absence->update(['etat' => 'justifiee']);
        }

        return back()->with('success', 'Justification traitée.');
    }
}