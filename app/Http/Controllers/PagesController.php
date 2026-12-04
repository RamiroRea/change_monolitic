<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Petition;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function home(Request $request)
    {
        // Categoría elegida en los botones (null = "Popular")
        $categoriaId = $request->query('categoria');

        try {
            // Peticiones recientes: las 3 últimas aceptadas
            $victorias = Petition::with('files')
                ->where('estado', 'aceptada')
                ->orderBy('updated_at', 'desc')
                ->take(3)
                ->get();

            // Botones de categorías
            $categories = Category::all();

            // Descubre peticiones: las 2 aceptadas con más firmas
            $query = Petition::with(['files', 'user'])->where('estado', 'aceptada');

            if ($categoriaId) {
                $query->where('categoria_id', $categoriaId);   // solo las de esa categoría
            }

            $destacadas = $query->orderBy('firmantes', 'desc')->take(2)->get();

        } catch (\Exception $e) {
            $victorias = collect();
            $categories = collect();
            $destacadas = collect();
        }

        return view('pages.home', compact('victorias', 'categories', 'destacadas', 'categoriaId'));
    }

    public function peticiones()
    {
        return view('pages.peticiones');
    }

    public function peticion()
    {
        return view('pages.peticion');
    }

    public function crear()
    {
        return view('pages.crear');
    }
}
