<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    // * Tabla a relacionar con el modelo
    protected $table = 'pedidos';

    // * Campos a poder llenar de manera masiva
    protected $fillable = [
        'producto',
        'cantidad',
        'total',
        'id_usuario'
    ];

    // * RELACIONES
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }
}
