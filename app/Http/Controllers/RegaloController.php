<?php

namespace App\Http\Controllers;

use App\Models\Regalo;
use Illuminate\Http\Request;

class RegaloController extends Controller
{
    public function index()
    {
        $regalos = Regalo::all();
        return view('regalos.index', compact('regalos'));
    }

    public function create()
    {
        return view('regalos.create');
    }

    public function store(Request $request)
    {
        Regalo::create($request->all());
        return redirect()->route('regalos.index')->with('success', 'Regalo creado correctamente.');
    }

    public function show($id)
    {
        $regalo = Regalo::findOrFail($id);
        return view('regalos.show', compact('regalo'));
    }

    public function edit($id)
    {
        $regalo = Regalo::findOrFail($id);
        return view('regalos.edit', compact('regalo'));
    }

    public function update(Request $request, $id)
    {
        $regalo = Regalo::findOrFail($id);
        $regalo->update($request->all());
        return redirect()->route('regalos.index')->with('success', 'Regalo actualizado.');
    }

    public function destroy($id)
    {
        Regalo::destroy($id);
        return redirect()->route('regalos.index')->with('success', 'Regalo eliminado.');
    }
}

