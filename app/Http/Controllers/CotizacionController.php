<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\Consulta;
use App\Models\Materiales;
use App\Models\Mano_Obra;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;


class CotizacionController extends Controller
{
    public function index(Request $request)
    {
        // Filtrar cotizaciones por nombre si se proporciona un término de búsqueda
        $search = $request->input('search');
        $cotizaciones = Cotizacion::with('user') // Cargar relación con usuario
            ->when($search, function ($query, $search) {
                return $query->where('nombre_cotizacion', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc') // Ordenar por la fecha de creación descendente
            ->get();

        return view('cotizacion.gestion_cotizacion_a', compact('cotizaciones'));
    }

    public function create()
    {
        $clientes = User::where('rol_id', 2)->get(); // Obteniendo usuarios con rol 2
        $materiales = Materiales::all();
        $manoObras = Mano_Obra::all();

        return view('cotizacion.crear_cotizacion', compact('clientes', 'materiales', 'manoObras'));
    }

    public function show($id)
    {
        $cotizacion = Cotizacion::with('user')->findOrFail($id);
        return view('cotizacion.show', compact('cotizacion'));
    }

    // Método para agregar materiales
    public function agregarMaterial(Request $request)
    {
        $material = Materiales::create([
            'nombre' => $request->nombre,
            'detalle' => $request->detalle,
            'unidad_medida' => $request->unidad_medida,
            'valor' => $request->valor,
            'cantidad' => $request->cantidad,
        ]);

        return response()->json($material);
    }

    // Método para agregar mano de obra
    public function agregarManoObra(Request $request)
    {
        $manoObra = Mano_Obra::create([
            'nombre' => $request->nombre,
            'detalle' => $request->detalle,
            'valor' => $request->valor,
            'cantidad' => $request->cantidad,
        ]);

        return response()->json($manoObra);
    }

    // Generar PDF basado en la cotización actual
    public function generarPDF(Request $request)
    {
        // Como los datos ya están siendo enviados como array, no necesitas usar json_decode aquí.
        $materiales = $request->input('materiales');
        $manoObra = $request->input('mano_obra');
        $nombreCotizacion = $request->input('nombre_cotizacion');
        $detalleCotizacion = $request->input('detalle');
        $cliente = $request->input('cliente');
        $fecha = $request->input('fecha');

        // Asegúrate de que $materiales y $manoObra sean siempre arrays
        if (!is_array($materiales)) {
            $materiales = [];
        }
        if (!is_array($manoObra)) {
            $manoObra = [];
        }

        // Calcula los subtotales
        $subtotalMateriales = array_sum(array_column($materiales, 'subtotal'));
        $subtotalManoObra = array_sum(array_column($manoObra, 'subtotal'));
        $subtotal = $subtotalMateriales + $subtotalManoObra;
        $iva = $subtotal * 0.19;
        $total = $subtotal + $iva;

        // Datos a pasar a la vista
        $data = [
            'materiales' => $materiales,
            'mano_obra' => $manoObra,
            'nombre_cotizacion' => $nombreCotizacion,
            'detalle' => $detalleCotizacion,
            'cliente' => $cliente,
            'fecha' => $fecha,
            'subtotal' => $subtotal,
            'iva' => $iva,
            'total' => $total
        ];

        try {
            $pdf = Pdf::loadView('cotizacion.cotizacion', $data);
            return $pdf->download('cotizacion.pdf');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error al generar el PDF: ' . $e->getMessage());
            return response()->json(['message' => 'Error al generar el PDF.'], 500);
        }
    }

    public function store(Request $request)
    {
        Log::info('Método store alcanzado con los datos:', $request->all());
        $request->validate([
            'nombre_cotizacion' => 'required|string|max:255',
            'detalle' => 'required|string',
            'cliente' => 'required|string|max:255',
            'fecha' => 'required|date',
            'archivo_pdf' => 'required|mimes:pdf|max:51200',
        ]);

        // Guardar el archivo PDF
        $archivoPath = null;
        if ($request->hasFile('archivo_pdf')) {
            $archivoPath = $request->file('archivo_pdf')->store('cotizaciones', 'public');
        }

        // Crear la cotización
        $cotizacion = new Cotizacion();
        $cotizacion->nombre_cotizacion = $request->nombre_cotizacion;
        $cotizacion->detalle = $request->detalle;
        // $cotizacion->cliente = $request->cliente;
        $cotizacion->fecha = $request->fecha;
        $cotizacion->adjunto = $archivoPath;
        $cotizacion->save();

        return response()->json(['message' => 'Cotización guardada exitosamente'], 200);
    }

    public function asignar(Request $request)
    {
        // Validar los datos recibidos
        $validatedData = $request->validate([
            'cotizacion_id' => 'required|exists:cotizacion,id',
            'user_id' => 'required|exists:users,id',
            'consulta_id' => 'required|exists:consulta,id',
        ]);

        // Buscar la cotización seleccionada
        $cotizacion = Cotizacion::find($validatedData['cotizacion_id']);

        // Asignar el user_id al usuario propietario de la consulta
        $cotizacion->user_id = $validatedData['user_id'];
        $cotizacion->save();

        // Actualizar la consulta con el cotizacion_id
        $consulta = Consulta::find($validatedData['consulta_id']);
        $consulta->cotizacion_id = $cotizacion->id;
        $consulta->save();

        return redirect()->back()->with('success', 'Cotización asignada correctamente y consulta actualizada.');
    }

    public function eliminar(Request $request)
    {
        try {
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:cotizacion,id'
            ]);

            Cotizacion::whereIn('id', $request->ids)->delete();

            return response()->json(['success' => true], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
