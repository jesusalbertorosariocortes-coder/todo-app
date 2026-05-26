<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index(Request $request)
{
    // Leer los parametros de busqueda
    $busqueda = $request->input('busqueda');
    $estado = $request->input('estado');

    // Consulta
    $tareas = Tarea::query()

        ->when($busqueda, function ($query, $busqueda) {
            $query->where('titulo', 'LIKE', '%' . $busqueda . '%')
                  ->orWhere('descripcion', 'LIKE', '%' . $busqueda . '%');
        })

        ->when($estado, function ($query, $estado) {
            $query->where('estado', $estado);
        })

        ->orderBy('created_at', 'desc')
        ->get();

    return view('tareas.index', compact('tareas', 'busqueda', 'estado'));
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