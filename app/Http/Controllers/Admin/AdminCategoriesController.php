<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoriesController extends Controller
{
    // Lista de categorías con cuántas peticiones tiene cada una
    public function index()
    {
        try {
            $categories = Category::withCount('petitions')->orderBy('name')->paginate(10);
        } catch (\Exception $e) {
            return redirect()->route('admin.home')->with('error', $e->getMessage());
        }

        return view('admin.categories.index', compact('categories'));
    }

    // Formulario vacío
    public function create()
    {
        $category = null;
        return view('admin.categories.edit-add', compact('category'));
    }

    // Guardar categoría nueva
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255|unique:categories,name',
        ]);

        try {
            $category = new Category();
            $category->name = $request->name;
            $category->save();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()->route('admincategories.index')->with('success', 'Categoría creada');
    }

    // Formulario con los datos
    public function edit($id)
    {
        try {
            $category = Category::findOrFail($id);
        } catch (\Exception $e) {
            return redirect()->route('admincategories.index')->with('error', 'La categoría no existe');
        }

        return view('admin.categories.edit-add', compact('category'));
    }

    // Guardar cambios
    public function update(Request $request, $id)
    {
        $request->validate([
            // unique, pero sin contar la propia categoría
            'name' => 'required|max:255|unique:categories,name,' . $id,
        ]);

        try {
            $category = Category::findOrFail($id);
            $category->name = $request->name;
            $category->save();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()->route('admincategories.index')->with('success', 'Categoría actualizada');
    }

    // Borrar: solo si NO tiene peticiones
    public function delete($id)
    {
        try {
            $category = Category::findOrFail($id);

            if ($category->petitions()->exists()) {
                return back()->with('error', 'No se puede borrar una categoría que tiene peticiones');
            }

            $category->delete();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admincategories.index')->with('success', 'Categoría borrada');
    }
}
