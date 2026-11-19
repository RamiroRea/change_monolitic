<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\Relations\BelongsTo;

class File extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'file_path', 'petition_id'];

    // N-1: a file belongs to one petition
    public function petition():BelongsTo
    {
        return $this->belongsTo(Petition::class);
    }
}
