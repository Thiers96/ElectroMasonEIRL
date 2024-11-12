<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consulta;
use Illuminate\Support\Facades\Auth;

class ConsultaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Verificar si el usuario es administrador o no
        if ($user->rol_id == '1') {
            // Si es administrador, obtener todas las consultas
            $consultas = Consulta::all();
            return view('consulta.gestion_consultas_a', compact('consultas'));
        } else {
            // Si es usuario normal, obtener solo sus consultas
            $consultas = Consulta::where('user_id', $user->id)->get();
            return view('consulta.gestion_consultas', compact('consultas'));
        }
    }

    public function create()
    {
        // Retornar la vista para crear una nueva consulta
        return view('consulta.consulta');
    }

    public function store(Request $request)
    {
        // Validar la solicitud
        $request->validate([
            'detalle' => 'required|string',
            'adjunto' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Crear una nueva consulta
        $consulta = new Consulta();
        $consulta->nombre_consulta = 'Consulta de ' . Auth::user()->name;
        $consulta->detalle = $request->detalle;
        $consulta->fecha = now();
        $consulta->user_id = Auth::id();

        // Verificar si hay un archivo adjunto
        if ($request->hasFile('adjunto')) {
            $path = $request->file('adjunto')->store('public/consultas');
            $consulta->adjunto = $path;
        }

        $consulta->save();

        // Redirigir al listado de consultas del usuario con mensaje de éxito
        return redirect()->route('gestion_consultas_user')->with('success', 'Consulta creada con éxito.');
    }

    public function mostrarRespuesta($id)
    {
        $consulta = Consulta::findOrFail($id);
        return view('consulta.consulta_a', compact('consulta'));
    }

    public function eliminar(Request $request)
    {
        $user = Auth::user();

        // Verificar si el usuario tiene permisos para eliminar consultas
        if ($user->rol_id == '1') {
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:consultas,id'
            ]);

            try {
                Consulta::whereIn('id', $request->ids)->delete();
                return redirect()->route('gestion_consultas_a')->with('success', 'Consultas eliminadas con éxito.');
            } catch (\Exception $e) {
                return redirect()->route('gestion_consultas_a')->with('error', 'Error al eliminar las consultas: ' . $e->getMessage());
            }
        } else {
            return redirect()->route('gestion_consultas_user')->with('error', 'No tiene permisos para eliminar consultas.');
        }
    }
}
