<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * * Recupera todos los pedidos asociados al usuario con ID 2. 
     * * Metodo para retornar todos los pedidos del usuario registrado con ID 2.
     */
    public function getOrderFromUserId2(User $user)
    {
        try {

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Usuario no encontrado.'
                ], 404);
            }

            $pedidos = $user->pedidos;

            return response()->json([
                'status' => 'success',
                'data' => $pedidos
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ha ocurrido un error al obtener los pedidos.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * * 5 - Encuentra todos los usuarios cuyos nombres comiencen con la letra "R".
     */
    public function getUsersWithNameStartingWithR()
    {
        $users = User::where('name', 'LIKE', 'R%')->get();

        if ($users->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se encontraron usuarios.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $users
        ], 200);
            
    }
}
