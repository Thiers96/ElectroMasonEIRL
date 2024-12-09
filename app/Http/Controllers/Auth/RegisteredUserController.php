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
            'name' => ['required', 'string', 'max:255'], // Nombre obligatorio y máximo 255 caracteres
            'apellido' => ['required', 'string', 'max:255'], // Apellido obligatorio y máximo 255 caracteres
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'], // Email único y formato válido
            'password' => ['required', 'confirmed', Rules\Password::defaults()], // Contraseña requerida con confirmación
            'ciudad_id' => ['required', 'integer', 'exists:ciudad,id'], // ID de ciudad debe existir en la tabla `ciudades`
            'rut' => ['required', 'string', 'max:255', 'unique:users,rut', new ValidRut()], // Validación personalizada para RUT
            'empresa' => ['nullable', 'string', 'max:255'], // Campo opcional para empresas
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
            'empresa' => $isEmpresa ? $request->empresa : null,
            'rol_id' => 2,
        ]);

        event(new Registered($user));

        // Autenticar automáticamente al usuario
        Auth::login($user);

        // Redirigir al `home_c` después de registrarse
        return redirect()->route('home_c');
    }
}
