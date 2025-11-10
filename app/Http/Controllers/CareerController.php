<?php
namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index() {
        $careers = Career::all();
        return view('careers.index', compact('careers'));
    }

    public function create() {
        return view('careers.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|unique:careers,name'
        ]);
        Career::create($request->all());
        return redirect()->route('careers.index')->with('success', 'Carrera creada con éxito!');
    }

    public function edit(Career $career) {
        return view('careers.edit', compact('career'));
    }

    public function update(Request $request, Career $career) {
        $request->validate([
            'name' => 'required|string|unique:careers,name,' . $career->id
        ]);
        $career->update($request->all());
        return redirect()->route('careers.index')->with('success', 'Carrera actualizada con éxito!');
    }

    public function destroy(Career $career) {
        $career->delete();
        return redirect()->route('careers.index')->with('success', 'Carrera eliminada.');
    }
}
