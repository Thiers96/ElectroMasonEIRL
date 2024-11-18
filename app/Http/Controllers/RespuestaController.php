<?php

namespace App\Http\Controllers;

use App\Models\Respuesta;
use App\Models\Consulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class RespuestaController extends Controller
{
    public function store(Request $request, $consultaId)
    {
        $request->validate([
            'nombre_respuesta' => 'required|string|max:255',
            'detalle' => 'required|string',
            'fecha' => 'required|date',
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

        Respuesta::create([
            'nombre_respuesta' => $request->input('nombre_respuesta'),
            'detalle' => $request->input('detalle'),
            'fecha' => $request->input('fecha'),
            'adjunto' => json_encode($adjuntos),
            'user_id' => $request->input('user_id'),
            'consulta_id' => $consulta->id,
            'cotizacion_id' => $request->input('cotizacion_id'),
        ]);

        return redirect()->route('gestion_consultas_a', $consultaId)->with('success', 'Respuesta creada exitosamente.');
    }

    public function show($id)
    {
        $respuesta = Respuesta::with('cotizacion')->findOrFail($id);
        $consulta = $respuesta->consulta;

        // Marcar la respuesta como vista
        if (!$respuesta->visto) {
            $respuesta->visto = true;
            $respuesta->save();
        }

        return view('consulta.respuesta', compact('respuesta', 'consulta'));
    }
}
