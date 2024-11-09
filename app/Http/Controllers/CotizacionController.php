<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use Illuminate\Http\Request;

class CotizacionController extends Controller
{
    public function index(Request $request)
    {
        // Filtrar cotizaciones por nombre si se proporciona un término de búsqueda
        $search = $request->input('search');
        $cotizaciones = Cotizacion::with('user') // Cargar relación con usuario
                        ->when($search, function($query, $search) {
                            return $query->where('nombre_cotizacion', 'like', "%{$search}%");
                        })
                        ->get();

        return view('cotizacion.gestion_cotizacion_a', compact('cotizaciones'));
    }

    public function create()
    {
        return view('cotizacion.crear_cotizacion');
    }

    public function show($id)
    {
        $cotizacion = Cotizacion::with('user')->findOrFail($id);
        return view('cotizacion.show', compact('cotizacion'));
    }
}
