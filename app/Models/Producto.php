<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    // Aquí le damos permiso a Laravel de guardar la imagen en la base de datos
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagen' // <-- ¡Esta es la pieza faltante!
    ];
}