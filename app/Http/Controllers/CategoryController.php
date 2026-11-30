<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return response()->json($categories, 200);
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);
        return response()->json($category, 200);
    }

    public function store(Request $request)
    {
        $validator = $this->validateName($request);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 422);
        }

        $category = Category::create($validator->validated());

        return response()->json(['message' => 'Category created', 'data' => $category], 201);
    }

    private function validateName(Request $request)
    {
        return Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);
    }
    // Petitions of a specific category
    public function listPetitions($id)
    {
        $category = Category::findOrFail($id);

        return response()->json($category->petitions);
    }
    // Number of petitions in a specific category
    public function countPetitions($id)
    {
        $category = Category::findOrFail($id);

        return response()->json([
            'categoria_id' => $category->nombre,
            'total'    => $category->petitions()->count(),
        ]);
    }
}
