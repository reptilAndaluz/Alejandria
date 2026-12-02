<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class AutorController extends Controller
{
    public function index(): View
    {
        $autores = Autor::withCount('libros')
            ->orderBy('apellidos')
            ->orderBy('nombre')
            ->get();

        return view('autor.index', ['autores' => $autores]);
    }

    public function create(): View
    {
        return view('autor.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:150'],
            'nacionalidad' => ['nullable', 'string', 'max:60'],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.string' => 'Los apellidos deben ser una cadena de texto.',
            'apellidos.max' => 'Los apellidos no pueden superar los 150 caracteres.',
            'nacionalidad.string' => 'La nacionalidad debe ser una cadena de texto.',
            'nacionalidad.max' => 'La nacionalidad no puede superar los 60 caracteres.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento no es válida.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ]);

        $datos['nombre'] = trim($datos['nombre']);
        $datos['apellidos'] = trim($datos['apellidos']);

        try {
            Autor::create($datos);

            return redirect()
                ->route('autor.index')
                ->with('success', 'Autor creado correctamente.');
        } catch (QueryException $e) {
            return back()
                ->withInput()
                ->with('error', 'No se pudo guardar el autor. Comprueba que el nombre y los apellidos no estén repetidos.');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'No se pudo guardar el autor.');
        }
    }
}
