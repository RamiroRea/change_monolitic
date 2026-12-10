<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

abstract class Controller
{
    // AuthorizesRequests añade $this->authorize(), que usa las Policies
    use AuthorizesRequests, ValidatesRequests;
}
