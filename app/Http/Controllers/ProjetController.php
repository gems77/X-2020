<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use App\Models\Localite;
use Illuminate\Http\Request;

class ProjetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projets = Projet::with('localite')->get();
        $localites = Localite::all();
        return view('projects.index', compact('projets', 'localites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $localites = Localite::all();
        return view('projects.create', compact('localites'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'codeProjet' => 'required|unique:projets,codeProjet',
            'nomProjet' => 'required',
            'dateLancement' => 'required|date',
            'duree' => 'required|integer|min:1',
            'codLocalite' => 'required|exists:localites,codLocalite'
        ]);

        Projet::create($request->all());

         return redirect()->route('projets.index')
                        ->with('success', 'Projet créé avec succès.');
                        
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
        $localites = Localite::all();
        return view('projects.formulaire', compact("localites"));
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $projet = Projet::findOrFail($id);
        $localites = Localite::all();
        return view('projects.edit', compact('projet', 'localites'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nomProjet' => 'required',
            'dateLancement' => 'required|date',
            'duree' => 'required|integer|min:1',
            'codLocalite' => 'required|exists:localites,codLocalite'
        ]);

        $projet = Projet::findOrFail($id);
        $projet->update($request->all());

        return redirect()->route('projets.index')
                        ->with('success', 'Projet mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $projet = Projet::findOrFail($id);
        $projet->delete();

        return redirect()->route('projets.index')
                        ->with('success', 'Projet supprimé avec succès.');
    }
}
