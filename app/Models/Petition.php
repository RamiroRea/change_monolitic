<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petition extends Model
{
    protected $fillable = [
        'titulo', 'descripcion', 'destinatario', 'firmantes', 'estado',
        'user_id', 'categoria_id',
    ];

    // Una petición pertenece a una categoría (N:1)
    public function category()
    {
        return $this->belongsTo(Category::class, 'categoria_id');
    }

    // Una petición la crea un usuario (N:1)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Usuarios que la han firmado (N:M, tabla petition_user)
    public function firmas()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    // Archivos (imágenes) de la petición (1:N, tabla files)
    public function files()
    {
        return $this->hasMany(File::class);
    }
}
