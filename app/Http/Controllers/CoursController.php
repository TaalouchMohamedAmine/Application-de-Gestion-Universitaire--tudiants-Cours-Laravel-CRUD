<?php

namespace App\Http\Controllers;

use App\Models\coursModel;
use App\Models\StudentsModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CoursController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cours = coursModel::all();
        return view('cours.index', compact('cours'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('cours.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_de_cours' => 'required|string|max:255',
            'code_de_cours' => 'required|string|max:255|unique:cours,code_de_cours',
            'nombre_de_credits' => 'nullable|integer',
        ]);

        coursModel::create($validated);

        return redirect()->route('cours.index')->with('success', 'Cours created successfully.');
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $cours = coursModel::findOrFail($id);
        return view('cours.show', compact('cours'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $cours = coursModel::findOrFail($id);
        return view('cours.edit', compact('cours'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $cours = coursModel::findOrFail($id);

        $validated = $request->validate([
            'nom_de_cours' => 'required|string|max:255',
            'code_de_cours' => 'required|string|max:255|unique:cours,code_de_cours,' . $id,
            'nombre_de_credits' => 'nullable|integer',
        ]);

        $cours->update($validated);

        return redirect()->route('cours.index')->with('success', 'Cours updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        coursModel::destroy($id);
        return redirect()->route('cours.index')->with('success', 'cours deleted successfully.');
    }
}
