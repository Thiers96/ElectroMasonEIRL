<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consulta;
use App\Models\Cotizacion;
use Illuminate\Support\Facades\Auth;

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search'); // Capturamos el término de búsqueda

        // Verificar si el usuario es administrador o no
        if ($user->rol_id == '1') {
            // Si es administrador, obtener todas las consultas con el filtro de búsqueda
            $consultas = Consulta::with(['user', 'respuestas'])
                ->when($search, function ($query, $search) {
                    return $query->where('nombre_consulta', 'like', "%{$search}%");
                })
                ->orderBy('created_at', 'desc') // Ordenar por la fecha de creación descendente
                ->get();

            return view('consulta.gestion_consultas_a', compact('consultas'));
        } else {
            // Si es usuario normal, obtener solo sus consultas con el filtro de búsqueda
            $consultas = Consulta::where('user_id', $user->id)
                ->with(['user', 'respuestas'])
                ->when($search, function ($query, $search) {
                    return $query->where('nombre_consulta', 'like', "%{$search}%");
                })
                ->orderBy('created_at', 'desc') // Ordenar por la fecha de creación descendente
                ->get();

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
            'adjuntos.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:51200',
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
        try {
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:consulta,id'
            ]);

            Consulta::whereIn('id', $request->ids)->delete();
            return response()->json(['success' => true], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        // Verificar si existe la consulta con el ID proporcionado
        $consulta = Consulta::findOrFail($id);

        // Retornar la vista con la información de la consulta
        return view('consulta.show', compact('consulta'));
    }
}
