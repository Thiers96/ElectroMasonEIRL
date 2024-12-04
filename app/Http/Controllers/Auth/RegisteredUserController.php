<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Rules\ValidRut;


class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'rut' => ['required', 'string', 'max:255', 'unique:users,rut', new ValidRut()],
            'empresa' => ['nullable', 'string', 'max:255'],
            // Otros campos...
        ]);

        // Obtener solo la parte numérica del RUT
        $numero = (int) preg_replace('/[^0-9]/', '', $request->rut);

        // Diferenciar entre persona y empresa
        $isEmpresa = $numero >= 50000000;

        // Crear el usuario con los datos validados
        $user = User::create([
            'name' => $request->name . ' ' . $request->apellido,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'ciudad_id' => $request->ciudad_id,
            'rut' => $request->rut,
            'empresa' => $isEmpresa ? ($request->empresa ?? 'Empresa genérica') : null,
            'rol_id' => 2, 
        ]);

        event(new Registered($user));

        return redirect(route('login'))->with('status', 'Registro exitoso. Por favor, inicia sesión.');
    }
}
