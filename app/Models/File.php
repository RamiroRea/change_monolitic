<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    protected $fillable = ['name', 'file_path', 'petition_id'];

    // Un archivo pertenece a una petición (N:1)
    public function petition()
    {
        return $this->belongsTo(Petition::class);
    }
}
