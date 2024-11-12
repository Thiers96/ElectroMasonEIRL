<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consulta;
use App\Models\Cotizacion;
use Illuminate\Support\Facades\Auth;

class ConsultaController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Verificar si el usuario es administrador o no
        if ($user->rol_id == '1') {
            // Si es administrador, obtener todas las consultas con la relación de usuario
            $consultas = Consulta::with('user')->get();
            return view('consulta.gestion_consultas_a', compact('consultas'));
        } else {
            // Si es usuario normal, obtener solo sus consultas
            $consultas = Consulta::where('user_id', $user->id)->with('user')->get();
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
            'nombre_consulta' => 'required|string|max:255',
            'adjuntos.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        // Crear una nueva consulta
        $consulta = new Consulta();
        $consulta->nombre_consulta = $request->nombre_consulta;
        $consulta->detalle = $request->detalle;
        $consulta->fecha = now();
        $consulta->user_id = Auth::id();

        // Guardar los archivos adjuntos
        $adjuntos = [];
        if ($request->hasFile('adjuntos')) {
            foreach ($request->file('adjuntos') as $adjunto) {
                $path = $adjunto->store('consultas', 'public');
                $adjuntos[] = $path; // Añadir la ruta del archivo al array
            }
        }

        if (!empty($adjuntos)) {
            $consulta->adjunto = json_encode($adjuntos); // Almacenar las rutas en formato JSON
        }

        $consulta->save();

        // Redirigir al listado de consultas del usuario con mensaje de éxito
        return redirect()->route('gestion_consultas_user')->with('success', 'Consulta creada con éxito.');
    }

    public function mostrarRespuesta($id)
    {
        $consulta = Consulta::findOrFail($id);
        $cotizaciones = Cotizacion::with('user')->get();
        return view('consulta.consulta_a', compact('consulta', 'cotizaciones'));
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
