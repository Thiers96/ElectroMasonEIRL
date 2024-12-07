<?php

namespace App\Http\Controllers;

use App\Models\Respuesta;
use App\Models\Consulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Cotizacion;


class RespuestaController extends Controller
{
    public function store(Request $request, $consultaId)
    {
        $request->validate([
            'nombre_respuesta' => 'required|string|max:255',
            'detalle' => 'required|string',
            'fecha' => 'required|date',
            'cotizacion_id' => 'nullable|exists:cotizacion,id',
        ]);

        $consulta = Consulta::findOrFail($consultaId);

        // Manejar archivos adjuntos
        $adjuntos = [];
        if ($request->hasFile('adjunto')) {
            foreach ($request->file('adjunto') as $file) {
                $path = $file->store('respuestas', 'public');
                $adjuntos[] = $path;
            }
        }

        // Crear la respuesta
        Respuesta::create([
            'nombre_respuesta' => $request->input('nombre_respuesta'),
            'detalle' => $request->input('detalle'),
            'fecha' => $request->input('fecha'),
            'adjunto' => json_encode($adjuntos),
            'user_id' => $request->input('user_id'),
            'consulta_id' => $consulta->id,
            'cotizacion_id' => $request->input('cotizacion_id'),
        ]);

        // Asignar el `user_id` a la cotización si se seleccionó una
        if ($request->filled('cotizacion_id')) {
            $cotizacion = Cotizacion::findOrFail($request->input('cotizacion_id'));
            $cotizacion->user_id = $consulta->user_id;
            $cotizacion->save();
        }

        return redirect()->route('gestion_consultas_a', $consultaId)->with('success', 'Respuesta creada exitosamente.');
    }

    public function show($id)
    {
        $respuesta = Respuesta::with('cotizacion')->findOrFail($id);
        $consulta = $respuesta->consulta;

        // Verificar si el usuario autenticado tiene el rol 2 antes de marcar como visto
        if (Auth::user()->rol_id === 2 && !$respuesta->visto) {
            $respuesta->visto = true;
            $respuesta->save();
        }

        return view('consulta.respuesta', compact('respuesta', 'consulta'));
    }
}
