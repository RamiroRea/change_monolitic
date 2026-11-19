<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\Relations\BelongsTo;
use \Illuminate\Database\Eloquent\Relations\BelongsToMany;
use \Illuminate\Database\Eloquent\Relations\HasMany;

class Petition extends Model
{
use HasFactory;
    protected $fillable = ['titulo', 'descripcion', 'destinatario', 'firmantes', 'estado',
        'user_id', 'category_id', 'image'];

    public function category():BelongsTo
    { return $this->belongsTo(Category::class, 'categoria_id'); }
    public function user():BelongsTo    { return $this->belongsTo(User::class); }
    public function firmas():BelongsToMany   { return $this->belongsToMany(User::class)->withTimestamps(); }
    public function files():HasMany    { return $this->hasMany(File::class); }
}
