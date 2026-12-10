<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\File;
use App\Models\Petition;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetitionController extends Controller
{
    // =========================================================
    //  SIN SESIÓN: index y show
    // =========================================================

    // Peticiones aceptadas, las más nuevas primero
    public function index()
    {
        try {
            $petitions = Petition::where('estado', 'aceptada')
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        $heading = 'Descubrir peticiones';
        return view('petitions.index', compact('petitions', 'heading'));
    }

    // Detalle de una petición
    public function show($id)
    {
        try {
            $petition = Petition::findOrFail($id);
        } catch (\Exception $e) {
            return redirect()->route('petitions.index')->with('error', 'La petición no existe');
        }

        return view('petitions.show', compact('petition'));
    }

    // =========================================================
    //  CON SESIÓN (protegidas con middleware('auth') en web.php)
    // =========================================================

    // Las peticiones que he creado yo
    public function listMine()
    {
        try {
            $petitions = Petition::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        $heading = 'Mis peticiones';
        return view('petitions.index', compact('petitions', 'heading'));
    }

    // Las peticiones que he firmado
    public function peticionesFirmadas()
    {
        try {
            $petitions = Auth::user()->firmas()->paginate(5);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return view('petitions.firmadas', compact('petitions'));
    }

    // ----- CREAR -----

    // Muestra el formulario
    public function create()
    {
        try {
            $categories = Category::all();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return view('petitions.create', compact('categories'));
    }

    // Guarda la petición nueva y su imagen
    public function store(Request $request)
    {
        // 1. Validar (fuera del try: si falla, Laravel vuelve al formulario con los errores)
        $request->validate([
            'titulo'       => 'required|max:255',
            'descripcion'  => 'required',
            'destinatario' => 'required|max:255',
            'categoria_id' => 'required|exists:categories,id',
            'files'   => 'required|array|max:5',      // al menos 1, como máximo 5
            'files.*' => 'image|max:5120',            // cada una: imagen y 5 MB
        ]);

        try {
            // 2. Crear la petición
            $petition = new Petition();
            $petition->titulo       = $request->titulo;
            $petition->descripcion  = $request->descripcion;
            $petition->destinatario = $request->destinatario;
            $petition->categoria_id = $request->categoria_id;
            $petition->user_id      = Auth::id();
            $petition->firmantes    = 0;
            $petition->estado       = 'pendiente';
            $petition->save();

            // 3. Guardar la imagen en la tabla files
            $this->fileUpload($request, $petition->id);
        } catch (\Exception $e) {
            return back()->with('error', 'Error creando la petición: ' . $e->getMessage())->withInput();
        }

        return redirect()->route('petitions.mine')->with('success', 'Petición creada. Está pendiente de aceptar.');
    }

    // ----- EDITAR -----

    // Muestra el formulario con los datos
    public function edit($id)
    {
        try {
            $petition = Petition::findOrFail($id);

            $this->authorize('update', $petition);   // PetitionPolicy@update: solo el creador o un admin

            $categories = Category::all();
        } catch (AuthorizationException $e) {
            return redirect()->route('petitions.index')->with('error', 'No puedes editar esta petición');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return view('petitions.edit', compact('petition', 'categories'));
    }

    // Guarda los cambios
    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo'       => 'required|max:255',
            'descripcion'  => 'required',
            'destinatario' => 'required|max:255',
            'categoria_id' => 'required|exists:categories,id',
            'files'   => 'nullable|array|max:5',
            'files.*' => 'image|max:5120', // al editar, la imagen es opcional
        ]);

        try {
            $petition = Petition::findOrFail($id);

            $this->authorize('update', $petition);   // PetitionPolicy@update: solo el creador o un admin

            $petition->titulo       = $request->titulo;
            $petition->descripcion  = $request->descripcion;
            $petition->destinatario = $request->destinatario;
            $petition->categoria_id = $request->categoria_id;
            $petition->save();

            // Si sube una imagen nueva, sustituye a la anterior
            if ($request->hasFile('files')) {
                $petition->files()->delete();               // quita las anteriores
                $this->fileUpload($request, $petition->id);
            }
        } catch (AuthorizationException $e) {
            return redirect()->route('petitions.index')->with('error', 'No puedes editar esta petición');
        } catch (\Exception $e) {
            return back()->with('error', 'Error actualizando la petición: ' . $e->getMessage())->withInput();
        }

        return redirect()->route('petitions.show', $petition->id)->with('success', 'Petición actualizada');
    }

    // ----- BORRAR -----

    public function delete($id)
    {
        try {
            $petition = Petition::findOrFail($id);

            $this->authorize('delete', $petition);   // PetitionPolicy@delete: solo el creador o un admin

            // Si ya tiene firmas, no se puede borrar
            if ($petition->firmas()->exists()) {
                return back()->with('error', 'No puedes borrar una petición que ya tiene firmas');
            }

            $petition->delete();           // sus files se borran solos (cascade)
        } catch (AuthorizationException $e) {
            return redirect()->route('petitions.index')->with('error', 'No tienes permiso para borrar esta petición');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('petitions.mine')->with('success', 'Petición borrada');
    }

    // ----- FIRMAR -----

    public function firmar($id)
    {
        try {
            $petition = Petition::findOrFail($id);

            // ¿Ya la ha firmado este usuario?
            if ($petition->firmas()->where('users.id', Auth::id())->exists()) {
                return back()->with('error', 'Ya has firmado esta petición');
            }

            $petition->firmas()->attach(Auth::id());     // guarda la firma en petition_user
            $petition->firmantes = $petition->firmantes + 1;
            $petition->save();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', '¡Gracias por firmar!');
    }

    // =========================================================
    //  AYUDANTE: sube la imagen y la guarda en la tabla files
    // =========================================================

    private function fileUpload(Request $request, $petitionId)
    {
        // Recorremos todas las imágenes enviadas
        foreach ($request->file('files') as $archivo) {
            $nombre = time() . '_' . uniqid() . '_' . $archivo->getClientOriginalName();

            // Se guarda en el disco: public/peticiones
            $archivo->move(public_path('peticiones'), $nombre);

            // Una fila en la tabla files por cada imagen
            $file = new File();
            $file->name        = $nombre;
            $file->file_path   = 'peticiones/' . $nombre;
            $file->petition_id = $petitionId;
            $file->save();
        }
    }
}
