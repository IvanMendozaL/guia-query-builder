<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\User;

class PedidoController extends Controller
{
    /**
     * * 3. Obtén la información detallada de los pedidos, incluyendo el nombre y correo electrónico de los usuarios.
     */
    public function getOrderDetailsWithUsernameAndEmail()
    {
        $pedido = Pedido::with('usuario:id,name,email')->get();

        if ($pedido->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se encontraron pedidos.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $pedido
        ], 200);
    }

    /**
     * * 4 - Recupera todos los pedidos cuyo total esté en el rango de $100 a $250.
     */
    public function getOrdersInTotalRange()
    {
        $pedidos = Pedido::whereBetween('total', [100, 250])->get();

        if ($pedidos->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se encontraron pedidos en el rango especificado.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $pedidos
        ], 200);
    }

    /**
     * * 6 - Calcula el total de registros en la tabla de pedidos para el usuario con ID 5.
     */
    public function getTotalOrdersForUserId5(User $user)
    {
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Usuario no encontrado.'
            ], 404);
        }

        $totalPedidos = $user->pedidos->count();

        return response()->json([
            'status' => 'success',
            'data' => $totalPedidos
        ], 200);
        
    }

    /**
     * * * 7 - Recupera todos los pedidos junto con la información de los usuarios, ordenándolos de forma descendente según el total del pedido.
     */
    public function getOrdersWithUsersOrderedByTotalDesc()
    {
        $pedidos = Pedido::with('usuario:id,name,email')->orderBy('total', 'desc')->get();

        if ($pedidos->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se encontraron pedidos.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $pedidos
        ], 200); 
    }

    /**
     * * 8 - Obtén la suma total del campo "total" en la tabla de pedidos.
     */
    public function getSumOfTotalFieldInPedidos()
    {
        $total = Pedido::sum('total');

        return response()->json([
            'status' => 'success',
            'data' => $total
        ], 200);
    }

    /**
     *  * 9 - Encuentra el pedido más económico, junto con el nombre del usuario asociado.
     */
    public function getCheapestOrderWithUserName()
    {
        $pedido = Pedido::orderBy('total', 'asc')->first();
        $pedido = $pedido::with('usuario:id,name')->find($pedido->id);

        if (!$pedido) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se encontraron pedidos.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'pedido' => $pedido
        ], 200);        
    }

    /**
     * * 10 -  Obtén el producto, la cantidad y el total de cada pedido, agrupándolos por usuario.
     */
    public function getOrdersGroupedByUser()
    {
        $pedidos = Pedido::with('usuario:id,name')->get()->groupBy('usuario.name');

        if ($pedidos->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se encontraron pedidos.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $pedidos
        ], 200);
    }
}
