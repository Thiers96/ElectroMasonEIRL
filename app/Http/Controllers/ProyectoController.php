<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;

class ProyectoController extends Controller
{
    public function index()
    {
        // Página principal para la gestión de proyectos, pasando los proyectos a la vista
        $proyectos = Proyecto::all();
        return view('proyecto.gestion_proyecto_a', compact('proyectos')); 
    }

    public function create()
    {
        return view('proyecto.crear_proyecto'); 
    }

    public function show($id)
    {
        return view('proyecto.gestion_proyecto_a.show', compact('id')); 
    }

    public function eliminar(Request $request)
    {
        // Eliminar los proyectos seleccionados
        $ids = $request->input('ids');

        if (!empty($ids)) {
            Proyecto::whereIn('id', $ids)->delete();
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'No se seleccionaron proyectos para eliminar.']);
        }
    }
}
