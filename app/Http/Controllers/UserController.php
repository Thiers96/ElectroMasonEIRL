<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Filtrar usuarios por nombre si se proporciona un término de búsqueda
        $search = $request->input('search');
        $usuarios = User::when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc') // Ordenar los usuarios más recientes primero
            ->get();

        return view('usuarios', compact('usuarios'));
    }

    public function eliminar(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:users,id'
        ]);

        try {
            User::whereIn('id', $request->ids)->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error al eliminar usuarios: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al eliminar usuarios.'], 500);
        }
    }
}
