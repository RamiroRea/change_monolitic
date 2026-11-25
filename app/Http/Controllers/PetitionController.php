<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Petition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetitionController extends Controller
{
    // ===== LISTAS =====

    // Todas las peticiones
    public function index()
    {
        $petitions = Petition::latest()->paginate(5);
        $heading = 'Descubrir peticiones';
        return view('petitions.index', compact('petitions', 'heading'));
    }

    // Las peticiones que he creado yo
    public function listMine()
    {
        $petitions = Petition::where('user_id', Auth::id())->latest()->paginate(5);
        $heading = 'Mis peticiones';
        return view('petitions.index', compact('petitions', 'heading'));
    }

    // Las peticiones que he firmado
    public function peticionesFirmadas()
    {
        $petitions = Auth::user()->firmas()->paginate(5);
        $heading = 'Peticiones firmadas';
        return view('petitions.index', compact('petitions', 'heading'));
    }

    // ===== VER UNA =====

    public function show($id)
    {
        $petition = Petition::findOrFail($id);
        return view('petitions.show', compact('petition'));
    }

    // ===== CREAR =====

    // Muestra el formulario
    public function create()
    {
        $categories = Category::all();
        return view('petitions.create', compact('categories'));
    }

    // Guarda la petición nueva
    public function store(Request $request)
    {
        $request->validate([
            'titulo'       => 'required|max:255',
            'descripcion'  => 'required',
            'destinatario' => 'required|max:255',
            'categoria_id' => 'required|exists:categories,id',
            'image'        => 'nullable|image|max:2048',
        ]);

        $petition = new Petition();
        $petition->titulo       = $request->titulo;
        $petition->descripcion  = $request->descripcion;
        $petition->destinatario = $request->destinatario;
        $petition->categoria_id = $request->categoria_id;
        $petition->user_id      = Auth::id();
        $petition->firmantes    = 0;

        // Si sube imagen, la guardamos en public/peticiones
        if ($request->hasFile('image')) {
            $nombre = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('peticiones'), $nombre);
            $petition->image = $nombre;
        }

        $petition->save();

        return redirect()->route('peticiones.show', $petition->id)
            ->with('success', 'Petición creada correctamente');
    }

    // ===== EDITAR =====

    // Muestra el formulario con los datos
    public function edit($id)
    {
        $petition = Petition::findOrFail($id);

        if ($petition->user_id != Auth::id()) {
            return redirect()->route('peticiones.index')->with('error', 'No puedes editar esta petición');
        }

        $categories = Category::all();
        return view('petitions.edit', compact('petition', 'categories'));
    }

    // Guarda los cambios
    public function update(Request $request, $id)
    {
        $petition = Petition::findOrFail($id);

        if ($petition->user_id != Auth::id()) {
            return redirect()->route('peticiones.index')->with('error', 'No puedes editar esta petición');
        }

        $request->validate([
            'titulo'       => 'required|max:255',
            'descripcion'  => 'required',
            'destinatario' => 'required|max:255',
            'categoria_id' => 'required|exists:categories,id',
            'image'        => 'nullable|image|max:2048',
        ]);

        $petition->titulo       = $request->titulo;
        $petition->descripcion  = $request->descripcion;
        $petition->destinatario = $request->destinatario;
        $petition->categoria_id = $request->categoria_id;

        if ($request->hasFile('image')) {
            $nombre = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('peticiones'), $nombre);
            $petition->image = $nombre;
        }

        $petition->save();

        return redirect()->route('peticiones.show', $petition->id)
            ->with('success', 'Petición actualizada');
    }

    // ===== BORRAR =====

    public function delete($id)
    {
        $petition = Petition::findOrFail($id);

        if ($petition->user_id != Auth::id()) {
            return redirect()->route('peticiones.index')->with('error', 'No puedes borrar esta petición');
        }

        $petition->firmas()->detach(); // quita sus firmas de petition_user
        $petition->delete();

        return redirect()->route('peticiones.mine')->with('success', 'Petición borrada');
    }

    // ===== FIRMAR =====

    public function firmar($id)
    {
        $petition = Petition::findOrFail($id);

        // ¿Ya la ha firmado este usuario?
        if ($petition->firmas()->where('users.id', Auth::id())->exists()) {
            return back()->with('error', 'Ya has firmado esta petición');
        }

        $petition->firmas()->attach(Auth::id());          // guarda la firma en petition_user
        $petition->firmantes = ($petition->firmantes ?? 0) + 1;
        $petition->save();

        return back()->with('success', '¡Gracias por firmar!');
    }
}
