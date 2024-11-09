<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    public function index()
    {
        // Página principal para la gestión de proyectos
        return view('proyecto.gestion_proyectos_a.index'); 
    }

    public function create()
    {
        // Página para crear un nuevo proyecto
        return view('gestion_proyectos_a.create'); 
    }

    public function show($id)
    {
        // Página para mostrar detalles de un proyecto específico
        return view('gestion_proyectos_a.show', compact('id')); 
    }
}
