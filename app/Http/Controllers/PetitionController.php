<?php

namespace App\Http\Controllers;

use App\Models\Petition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PetitionController extends Controller
{
    // List all petitions (public)
    public function index()
    {
        $petitions = Petition::all();

        return response()->json($petitions);
    }

    // Show one petition (public)
    public function show($id)
    {
        $petition = Petition::findOrFail($id);

        return response()->json($petition);
    }

    // Create a petition (public: user_id comes in the body)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo'       => 'required|string|max:255',
            'descripcion'  => 'required|string',
            'destinatario' => 'required|string',
            'categoria_id' => 'required|exists:categories,id',
            'user_id'      => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 422);
        }

        $data = $validator->validated();
        $data['firmantes'] = 0;
        $data['estado'] = 'pendiente';

        $petition = Petition::create($data);

        return response()->json(['message' => 'Petition created', 'data' => $petition], 201);
    }

    // Edit a petition (login needed, only its owner)
    // Change only the state of a petition
    public function updateEstado(Request $request, $id)
    {
        $petition = Petition::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'estado' => 'required|in:aceptada,pendiente',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 422);
        }

        $petition->estado = $request->estado;
        $petition->save();

        return response()->json(['message' => 'State updated', 'data' => $petition]);
    }
    // Delete a petition (login needed, only its owner)
    public function delete(Request $request, $id)
    {
        $petition = Petition::findOrFail($id);

        if ($petition->user_id != $request->user()->id) {
            return response()->json(['message' => 'This is not your petition'], 403);
        }

        $petition->firmas()->detach();  // remove its signatures first
        $petition->delete();

        return response()->json(['message' => 'Petition deleted']);
    }
    public function firmar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'     => 'required|exists:users,id',
            'petition_id' => 'required|exists:petitions,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 422);
        }

        $petition = Petition::findOrFail($request->petition_id);

        // Check if this user already signed it
        if ($petition->firmas()->where('user_id', $request->user_id)->exists()) {
            return response()->json(['message' => 'This user already signed this petition'], 409);
        }

        // Save the signature in petition_user and add 1 to the counter
        $petition->firmas()->attach($request->user_id);
        $petition->firmantes = $petition->firmantes + 1;
        $petition->save();

        return response()->json(['message' => 'Petition signed', 'data' => $petition]);
    }
// Category of a specific petition
    public function verCategoria($id)
    {
        $petition = Petition::findOrFail($id);

        return response()->json($petition->category);
    }
    // Change any column of a petition (send only the ones you want to change)
    public function updatePetitionAny(Request $request, $id)
    {
        $petition = Petition::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'titulo'       => 'sometimes|string|max:255',
            'descripcion'  => 'sometimes|string',
            'destinatario' => 'sometimes|string',
            'categoria_id' => 'sometimes|exists:categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 422);
        }

        $petition->update($validator->validated());

        return response()->json(['message' => 'Petition updated', 'data' => $petition]);
    }
    // Delete a petition, but only if nobody has signed it
    public function destroy($id)
    {
        $petition = Petition::findOrFail($id);
//if ($petition->firmantes > 0)
        if ($petition->firmas()->exists()) {
            return response()->json(['message' => 'This petition has signatures and cannot be deleted'], 409);
        }

        $petition->delete();

        return response()->json(['message' => 'Petition deleted']);
    }
}
