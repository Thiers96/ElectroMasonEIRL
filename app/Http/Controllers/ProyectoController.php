<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProyectoController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Obtener el término de búsqueda
        $search = $request->input('search');

        // Verificar si el usuario es administrador o cliente
        if ($user->rol_id == '1') {
            // Si es administrador, obtener todos los proyectos o filtrar por búsqueda
            $proyectos = Proyecto::when($search, function ($query, $search) {
                return $query->where('nombre_proyecto', 'like', '%' . $search . '%');
            })
                ->orderBy('created_at', 'desc') // Ordenar por la fecha de creación descendente
                ->get();
            return view('proyecto.gestion_proyecto_a', compact('proyectos'));
        } else {
            // Si es usuario normal, obtener solo sus proyectos o filtrar por búsqueda
            $proyectos = Proyecto::where('user_id', $user->id)
                ->when($search, function ($query, $search) {
                    return $query->where('nombre_proyecto', 'like', '%' . $search . '%');
                })
                ->orderBy('created_at', 'desc') // Ordenar por la fecha de creación descendente
                ->get();
            return view('proyecto.gestion_proyecto', compact('proyectos'));
        }
    }

    public function create()
    {
        // Solo los administradores pueden crear nuevos proyectos
        $user = Auth::user();
        $cotizaciones = \App\Models\Cotizacion::all();
        $clientes = \App\Models\User::where('rol_id', 2)->get(); // Obtener usuarios con rol cliente
        $administradores = \App\Models\User::where('rol_id', 1)->get(); // Obtener usuarios con rol administrador
        $ciudades = \App\Models\Ciudad::all(); // Obtener todas las ciudades

        if ($user->rol_id == '1') {
            return view('proyecto.crear_proyecto', compact('cotizaciones', 'clientes', 'administradores', 'ciudades'));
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
                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false, 'message' => 'No se seleccionaron proyectos para eliminar.']);
            }
        } else {
            // Si es usuario normal, eliminar solo sus proyectos seleccionados
            if (!empty($ids)) {
                Proyecto::whereIn('id', $ids)->where('user_id', $user->id)->delete();
                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false, 'message' => 'No se seleccionaron proyectos para eliminar.']);
            }
        }
    }

    public function store(Request $request)
    {
        // Validar los datos ingresados por el usuario
        $request->validate([
            'nombre_proyecto' => 'required|string|max:255',
            'detalle' => 'required|string',
            'fecha_ini' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_ini',
            'cliente_id' => 'required|exists:users,id',
            'ciudad_id' => 'required|exists:ciudad,id',
            'cotizacion_id' => 'required|exists:cotizacion,id',
        ]);

        // Crear un nuevo proyecto con los datos validados
        $proyecto = new Proyecto();
        $proyecto->nombre_proyecto = $request->input('nombre_proyecto');
        $proyecto->detalle = $request->input('detalle');
        $proyecto->fecha_ini = $request->input('fecha_ini');
        $proyecto->fecha_fin = $request->input('fecha_fin');
        $proyecto->user_id = $request->input('cliente_id'); // Asignar el cliente
        $proyecto->ciudad_id = $request->input('ciudad_id');
        $proyecto->cotizacion_id = $request->input('cotizacion_id');
        $proyecto->fase_id = 1; // Al crear el proyecto, se le asigna la fase inicial "1"
        $proyecto->observaciones = Carbon::now()->format('d-m-Y') . ': Sin Problemas'; // Asignar observaciones con la fecha actual

        // Guardar el proyecto en la base de datos
        $proyecto->save();

        // Redirigir a la lista de proyectos con un mensaje de éxito
        return redirect()->route('gestion_proyectos')->with('success', 'Proyecto creado exitosamente.');
    }

    public function cambiarEstado($id)
    {
        // Lógica para cambiar o visualizar el estado del proyecto
        $proyecto = Proyecto::findOrFail($id);
        // Por ejemplo, cambiar de estado
        if ($proyecto->estado === 'en_proceso') {
            $proyecto->estado = 'finalizado';
        } else {
            $proyecto->estado = 'en_proceso';
        }
        $proyecto->save();

        return redirect()->route('gestion_proyectos')->with('success', 'Estado del proyecto actualizado');
    }

    public function edit($id)
    {
        $user = Auth::user();
        $proyecto = Proyecto::findOrFail($id);
        $clientes = \App\Models\User::where('rol_id', 2)->get(); // Obtener usuarios con rol cliente
        $administradores = \App\Models\User::where('rol_id', 1)->get(); // Obtener usuarios con rol administrador
        $ciudades = \App\Models\Ciudad::all(); // Obtener todas las ciudades
        $fases = \App\Models\Fase::all(); // Obtener todas las fases disponibles

        if ($user->rol_id == '1' || $proyecto->user_id == $user->id) {
            return view('proyecto.editar_proyecto', compact('proyecto', 'clientes', 'administradores', 'ciudades', 'fases'));
        } else {
            return redirect()->route('gestion_proyectos')->with('error', 'No tiene permisos para editar este proyecto.');
        }
    }

    public function update(Request $request, $id)
    {
        // Validar los datos ingresados por el usuario
        $validatedData = $request->validate([
            'nombre_proyecto' => 'required|string|max:255',
            'detalle' => 'required|string',
            'fecha_ini' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_ini',
            'cliente_id' => 'required|exists:users,id',
            'ciudad_id' => 'required|exists:ciudad,id',
            'fase_id' => 'required|exists:fase,id',
            'observaciones' => 'nullable|string',
            'adjuntos.*' => 'file|mimes:jpg,jpeg,png,pdf|max:51200', // Validación de archivos
        ]);

        // Encontrar el proyecto y actualizar los datos
        $proyecto = Proyecto::findOrFail($id);

        // Asignar los datos validados al proyecto
        $proyecto->nombre_proyecto = $validatedData['nombre_proyecto'];
        $proyecto->detalle = $validatedData['detalle'];
        $proyecto->fecha_ini = $validatedData['fecha_ini'];
        $proyecto->fecha_fin = $validatedData['fecha_fin'];
        $proyecto->user_id = $validatedData['cliente_id']; // Asignar cliente seleccionado
        $proyecto->ciudad_id = $validatedData['ciudad_id'];
        $proyecto->fase_id = $validatedData['fase_id'];

        // Guardar los archivos adjuntos
        $archivosAdjuntos = $proyecto->adjunto ? json_decode($proyecto->adjunto, true) : [];

        if ($request->hasFile('adjuntos')) {
            foreach ($request->file('adjuntos') as $file) {
                $path = $file->store('proyectos/adjuntos', 'public');
                $archivosAdjuntos[] = $path;
            }
        }

        // Actualizar el campo 'adjunto' en el proyecto
        $proyecto->adjunto = json_encode($archivosAdjuntos);

        // Actualizar las observaciones, si existen en la solicitud
        if (isset($validatedData['observaciones'])) {
            $proyecto->observaciones = $validatedData['observaciones'];
        }
        
        $proyecto->save();

        return redirect()->route('gestion_proyectos')->with('success', 'Proyecto actualizado exitosamente.');
    }
    // Método para mostrar la vista del proyecto al cliente
    public function showCliente($id)
    {
        // Obtener el proyecto especificado por ID
        $proyecto = Proyecto::findOrFail($id);

        // Obtener los datos relacionados (clientes, ciudades, fases)
        $clientes = \App\Models\User::all();
        $ciudades = \App\Models\Ciudad::all();
        $fases = \App\Models\Fase::all();

        // Retornar la vista 'ver_proyecto_cliente' con los datos del proyecto
        return view('proyecto.ver_proyecto_cliente', [
            'proyecto' => $proyecto,
            'clientes' => $clientes,
            'ciudades' => $ciudades,
            'fases' => $fases,
        ]);
    }
}
