<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use Illuminate\Support\Facades\Auth;

class ProyectoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Verificar si el usuario es administrador o no
        if ($user->rol_id == '1') {
            // Si es administrador, obtener todos los proyectos
            $proyectos = Proyecto::all();
            return view('proyecto.gestion_proyecto_a', compact('proyectos'));
        } else {
            // Si es usuario normal, obtener solo sus proyectos
            $proyectos = Proyecto::where('user_id', $user->id)->get();
            return view('proyecto.gestion_proyecto', compact('proyectos'));
        }
    }

    public function create()
    {
        // Solo los administradores pueden crear nuevos proyectos
        $user = Auth::user();

        if ($user->rol_id == '1') {
            return view('proyecto.crear_proyecto');
        } else {
            return redirect()->route('gestion_proyectos')->with('error', 'No tiene permisos para crear proyectos.');
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        $proyecto = Proyecto::findOrFail($id);

        // Verificar si el proyecto pertenece al usuario (si no es administrador)
        if ($user->rol_id == '1' || $proyecto->user_id == $user->id) {
            return view('proyecto.show', compact('proyecto'));
        } else {
            return redirect()->route('gestion_proyectos')->with('error', 'No tiene permisos para ver este proyecto.');
        }
    }

    public function eliminar(Request $request)
    {
        $user = Auth::user();
        $ids = $request->input('ids');

        if ($user->rol_id == '1') {
            // Si es administrador, eliminar los proyectos seleccionados
            if (!empty($ids)) {
                Proyecto::whereIn('id', $ids)->delete();
                return redirect()->route('gestion_proyectos')->with('success', 'Proyectos eliminados con éxito.');
            } else {
                return redirect()->route('gestion_proyectos')->with('error', 'No se seleccionaron proyectos para eliminar.');
            }
        } else {
            // Si es usuario normal, eliminar solo sus proyectos seleccionados
            if (!empty($ids)) {
                Proyecto::whereIn('id', $ids)->where('user_id', $user->id)->delete();
                return redirect()->route('gestion_proyectos')->with('success', 'Proyectos eliminados con éxito.');
            } else {
                return redirect()->route('gestion_proyectos')->with('error', 'No se seleccionaron proyectos para eliminar.');
            }
        }
    }
}
