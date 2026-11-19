<?php
namespace App\Http\Controllers;

use App\Models\File;

class FileController extends Controller
{
    public function show($id)
    {
        return File::with('petition')->findOrFail($id);
    }
}
