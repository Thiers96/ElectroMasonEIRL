<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CotizacionController extends Controller
{
    public function index(){
        //Pagina principal
        return 'index';
    }

    public function create(){
        //Encargado de la creacion de datos
        return 'create';
    }

    public function show(){
        //Encargado de mostrar los datos
        return 'show';
    }
}
