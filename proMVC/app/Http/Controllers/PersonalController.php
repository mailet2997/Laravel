<?php

namespace App\Http\Controllers;

use App\Models\Personal;
use Illuminate\Http\Request;

class PersonalController extends Controller
{
    public function index()
    {
        $personales = Personal::all();
        $role = "Administrador"; //  quemado
        return view('personal.index', compact('personales', 'role'));
    }

    public function create()
    {
        $role = "Administrador"; //  quemado
        return view('personal.create', compact('role'));
    }

    public function store(Request $request)
    {
        Personal::create($request->all());
        return redirect()->route('personal.index');
    }

    public function show($id)
    {
        $p = Personal::findOrFail($id);
        $role = "Administrador"; //  quemado
        return view('personal.show', compact('p', 'role'));
    }

    public function edit($id)
    {
        $p = Personal::findOrFail($id);
        $role = "Administrador"; //  quemado
        return view('personal.edit', compact('p', 'role'));
    }

    public function update(Request $request, $id)
    {
        $p = Personal::findOrFail($id);
        $p->update($request->all());
        return redirect()->route('personal.index');
    }

    public function destroy($id)
    {
        $p = Personal::findOrFail($id);
        $p->delete();
        return redirect()->route('personal.index');
    }
}
