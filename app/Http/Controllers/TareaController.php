<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::orderBy('created_at', 'desc')->get();

        return view('tareas.index', compact('tareas'));
    }

    public function create()
    {
        return view('tareas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:200',
            'descripcion' => 'nullable|max:500',
            'estado' => 'required'
        ]);

        Tarea::create($request->all());

        return redirect('/tareas')
            ->with('exito', 'Tarea creada');
    }

    public function edit($id)
    {
        $tarea = Tarea::findOrFail($id);

        return view('tareas.edit', compact('tarea'));
    }

    public function update(Request $request, $id)
    {
        $tarea = Tarea::findOrFail($id);

        $tarea->update($request->all());

        return redirect('/tareas')
            ->with('exito', 'Tarea actualizada');
    }

    public function destroy($id)
    {
        $tarea = Tarea::findOrFail($id);

        $tarea->delete();

        return redirect('/tareas')
            ->with('exito', 'Tarea eliminada');
    }
}  