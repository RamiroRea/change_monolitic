<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminUsersController extends Controller
{
    // Lista de usuarios con cuántas peticiones han creado y firmado
    public function index()
    {
        try {
            $users = User::withCount(['petitions', 'firmas'])->orderBy('name')->paginate(10);
        } catch (\Exception $e) {
            return redirect()->route('admin.home')->with('error', $e->getMessage());
        }

        return view('admin.users.index', compact('users'));
    }

    // Formulario con los datos del usuario
    public function edit($id)
    {
        try {
            $user = User::findOrFail($id);
        } catch (\Exception $e) {
            return redirect()->route('adminusers.index')->with('error', 'El usuario no existe');
        }

        return view('admin.users.edit', compact('user'));
    }

    // Guardar cambios (nombre, email y rol)
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'    => 'required|max:255',
            'email'   => 'required|email|max:255|unique:users,email,' . $id,
            'role_id' => 'required|in:1,2',
        ]);

        try {
            $user = User::findOrFail($id);

            // El admin no puede quitarse a sí mismo el rol de admin
            if ($user->id == Auth::id() && $request->role_id != 2) {
                return back()->with('error', 'No puedes quitarte tu propio rol de administrador')->withInput();
            }

            $user->name    = $request->name;
            $user->email   = $request->email;
            $user->role_id = $request->role_id;
            $user->save();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()->route('adminusers.index')->with('success', 'Usuario actualizado');
    }

    // Borrar: solo si no ha firmado ni creado peticiones
    public function delete($id)
    {
        try {
            $user = User::findOrFail($id);

            if ($user->id == Auth::id()) {
                return back()->with('error', 'No puedes borrarte a ti mismo');
            }

            if ($user->firmas()->exists()) {
                return back()->with('error', 'No se puede borrar un usuario que ha firmado peticiones');
            }

            if ($user->petitions()->exists()) {
                return back()->with('error', 'No se puede borrar un usuario que ha creado peticiones');
            }

            $user->delete();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('adminusers.index')->with('success', 'Usuario borrado');
    }
}
