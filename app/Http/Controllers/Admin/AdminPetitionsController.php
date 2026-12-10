<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\File;
use App\Models\Petition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPetitionsController extends Controller
{
    // Lista de TODAS las petitions (filtro opcional por estado)
    public function index(Request $request)
    {
        $estado = $request->query('estado');

        try {
            $query = Petition::with(['user', 'category'])->orderBy('created_at', 'desc');

            if ($estado == 'pendiente' || $estado == 'aceptada') {
                $query->where('estado', $estado);
            }

            $petitions = $query->paginate(10)->withQueryString();
        } catch (\Exception $e) {
            return redirect('/')->with('error', $e->getMessage());
        }

        return view('admin.petitions.index', compact('petitions', 'estado'));
    }

    // Detalle de una petición, con sus imágenes y quién la ha firmado
    public function show($id)
    {
        try {
            $petition = Petition::with(['user', 'category', 'files', 'firmas'])->findOrFail($id);
        } catch (\Exception $e) {
            return redirect()->route('admin.petitions.index')->with('error', 'La petición no existe');
        }

        return view('admin.petitions.show', compact('petition'));
    }

    // Formulario vacío (nueva petición)
    public function create()
    {
        try {
            $categories = Category::all();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        $petition = null; // la vista edit-add sabe que es "nueva" porque no hay petición
        return view('admin.petitions.edit-add', compact('petition', 'categories'));
    }

    // Guardar la petición nueva
    public function store(Request $request)
    {
        $request->validate([
            'titulo'       => 'required|max:255',
            'descripcion'  => 'required',
            'destinatario' => 'required|max:255',
            'categoria_id' => 'required|exists:categories,id',
            'estado'       => 'required|in:pendiente,aceptada',
            'files'        => 'required|array|max:5',
            'files.*'      => 'image|max:5120',
        ]);

        try {
            $petition = new Petition();
            $petition->titulo       = $request->titulo;
            $petition->descripcion  = $request->descripcion;
            $petition->destinatario = $request->destinatario;
            $petition->categoria_id = $request->categoria_id;
            $petition->estado       = $request->estado;
            $petition->user_id      = Auth::id();   // la crea el admin
            $petition->firmantes    = 0;
            $petition->save();

            $this->fileUpload($request, $petition->id);
        } catch (\Exception $e) {
            return back()->with('error', 'Error creando la petición: ' . $e->getMessage())->withInput();
        }

        return redirect()->route('admin.petitions.index')->with('success', 'Petición creada');
    }

    // Formulario con los datos de la petición
    public function edit($id)
    {
        try {
            $petition = Petition::with('files')->findOrFail($id);
            $categories = Category::all();
        } catch (\Exception $e) {
            return redirect()->route('admin.petitions.index')->with('error', 'La petición no existe');
        }

        return view('admin.petitions.edit-add', compact('petition', 'categories'));
    }

    // Guardar los cambios
    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo'       => 'required|max:255',
            'descripcion'  => 'required',
            'destinatario' => 'required|max:255',
            'categoria_id' => 'required|exists:categories,id',
            'estado'       => 'required|in:pendiente,aceptada',
            'files'        => 'nullable|array|max:5',
            'files.*'      => 'image|max:5120',
        ]);

        try {
            $petition = Petition::findOrFail($id);
            $petition->titulo       = $request->titulo;
            $petition->descripcion  = $request->descripcion;
            $petition->destinatario = $request->destinatario;
            $petition->categoria_id = $request->categoria_id;
            $petition->estado       = $request->estado;
            $petition->save();

            // Si se suben imágenes nuevas, sustituyen a las anteriores
            if ($request->hasFile('files')) {
                $petition->files()->delete();
                $this->fileUpload($request, $petition->id);
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error actualizando la petición: ' . $e->getMessage())->withInput();
        }

        return redirect()->route('admin.petitions.index')->with('success', 'Petición actualizada');
    }

    // Borrar: solo si NO tiene firmas
    public function delete($id)
    {
        try {
            $petition = Petition::findOrFail($id);

            if ($petition->firmas()->exists()) {
                return back()->with('error', 'No se puede borrar una petición que ya tiene firmas');
            }

            $petition->delete(); // sus files se borran solos (cascade); el usuario y la categoría no se tocan
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.petitions.index')->with('success', 'Petición borrada');
    }

    // Cambiar el estado: pendiente <-> aceptada
    public function cambiarEstado($id)
    {
        try {
            $petition = Petition::findOrFail($id);
            $petition->estado = $petition->estado == 'aceptada' ? 'pendiente' : 'aceptada';
            $petition->save(); // save() también actualiza updated_at (orden de "Victorias recientes")
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Estado cambiado a "' . $petition->estado . '"');
    }

    // Sube las imágenes y crea una fila en files por cada una
    private function fileUpload(Request $request, $petitionId)
    {
        foreach ($request->file('files') as $archivo) {
            $nombre = time() . '_' . uniqid() . '_' . $archivo->getClientOriginalName();
            $archivo->move(public_path('petitions'), $nombre);

            $file = new File();
            $file->name        = $nombre;
            $file->file_path   = 'petitions/' . $nombre;
            $file->petition_id = $petitionId;
            $file->save();
        }
    }
}
