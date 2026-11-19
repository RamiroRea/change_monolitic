<?php

namespace App\Http\Controllers;

use App\Models\Petition;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    // List all users
    public function index()
    {
        $users = User::all();

        return response()->json($users);
    }

    // Show one user
    public function show($id)
    {
        $user = User::findOrFail($id);

        return response()->json($user);
    }

    // Create a new user
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 422);
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['message' => 'User created', 'data' => $user], 201);
    }

    // Log in and get a token
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Wrong email or password'], 401);
        }

        $token = $user->createToken('token')->plainTextToken;

        return response()->json(['message' => 'Logged in', 'token' => $token]);
    }

    // Log out (deletes the current token)
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }

    // Data of the logged-in user
    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    // Edit the logged-in user
    public function update(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 422);
        }

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json(['message' => 'User updated', 'data' => $user]);
    }

    // Delete the logged-in user
    public function delete(Request $request)
    {
        $user = $request->user();

        $user->firmas()->detach();   // remove their signatures
        $user->tokens()->delete();   // remove their login tokens
        $user->delete();

        return response()->json(['message' => 'User deleted']);
    }

    // Petitions created by the logged-in user
    public function misPeticiones(Request $request)
    {
        return response()->json($request->user()->petitions);
    }

    // Petitions signed by the logged-in user
    public function peticionesFirmadas(Request $request)
    {
        return response()->json($request->user()->firmas);
    }
    // Sign a petition (no login: user_id and petition_id come in the body)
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
    public function usuariosFirmantes(){
        $users=User::has('firmas')->get();
        return response()->json($users);
    }
}
