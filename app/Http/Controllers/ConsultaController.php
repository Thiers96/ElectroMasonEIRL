<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consulta;

class ConsultaController extends Controller
{
    public function index()
    {
        // Obtener todas las consultas desde la base de datos
        $consultas = Consulta::all();

        // Pasar los datos a la vista
        return view('consulta.gestion_consultas_a', compact('consultas'));
    }

    public function mostrarRespuesta($id)
    {
        $consulta = Consulta::findOrFail($id); // Encuentra la consulta usando el ID

        // Puedes pasar la consulta a la vista para mostrar los detalles si es necesario
        return view('consulta.consulta_a', compact('consulta'));
    }


    public function eliminar(Request $request)
    {
        // Validar que el 'ids' esté presente y sea un array
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:consultas,id' // Asegurarse de que cada id exista en la tabla 'consultas'
        ]);

        try {
            // Eliminar las consultas seleccionadas
            Consulta::whereIn('id', $request->ids)->delete();

            // Retornar una respuesta exitosa
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            // Retornar una respuesta de error
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }



    public function show() {}
}
