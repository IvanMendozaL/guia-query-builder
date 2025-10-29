<?php

use App\Http\Controllers\PedidoController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ? GRUPO DE RUTAS PARA LOS PEDIDOS
Route::controller(PedidoController::class)->group(function () {

    // * 3 - Ruta para obtener todos los pedidos con el nombre de usuario y su correo
    Route::get('/pedidos', 'getOrderDetailsWithUsernameAndEmail');

    // * 4 - Ruta para obtener todos los pedidos en un rango de total especifico
    Route::get('/pedidos/rango/total', 'getOrdersInTotalRange');

    // * 6 - Calcula el total de registros en la tabla de pedidos para el usuario con ID 5.
    Route::get('/pedidos/usuario/{user}/total', 'getTotalOrdersForUserId5');

    // * 7 - Recupera todos los pedidos junto con la información de los usuarios, ordenándolos de forma descendente según el total del pedido.
    Route::get('/pedidos/con-usuarios/ordenados', 'getOrdersWithUsersOrderedByTotalDesc');

    // * 8 - Obtén la suma total del campo "total" en la tabla de pedidos.
    Route::get('/pedidos/suma-total', 'getSumOfTotalFieldInPedidos');

    // * 9  Encuentra el pedido más económico, junto con el nombre del usuario asociado.
    Route::get('/pedidos/mas-economico', 'getCheapestOrderWithUserName');

    // * 10 -  Obtén el producto, la cantidad y el total de cada pedido, agrupándolos por usuario.
    Route::get('/pedidos/agrupados/por-usuario', 'getOrdersGroupedByUser');
});

// ? GRUPO DE RUTAS PARA LOS USUARIOS
Route::controller(UserController::class)->group(function () {

    // * 2 - Ruta para obtener todos los pedidos del usuario con un ID especifico
    Route::get('/pedidos/usuario/{user}', 'getOrderFromUserId2');

    // * 5 - Encuentra todos los usuarios cuyos nombres comiencen con la letra "R".
    Route::get('/usuarios/nombre/r', 'getUsersWithNameStartingWithR');
});