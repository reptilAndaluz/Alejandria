<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class LibroController extends Controller
{
    public function index(): View
    {
        $libros = Libro::with('autor')
            ->orderBy('titulo')
            ->get();

        return view('libro.index', ['libros' => $libros]);
    }

    public function create(): View
    {
        $autores = Autor::orderBy('apellidos')
            ->orderBy('nombre')
            ->get();

        return view('libro.create', ['autores' => $autores]);
    }

    public function store(Request $request): RedirectResponse
    {
        $anioActual = (int) date('Y');

        $datos = $request->validate([
            'autor_id' => ['required', 'exists:autor,id'],
            'titulo' => ['required', 'string', 'max:200'],
            'isbn' => ['required', 'string', 'unique:libro,isbn', 'regex:/^(\d{10}|\d{13})$/'],
            'anio_publicacion' => ['required', 'integer', 'min:1000', 'max:'.$anioActual],
            'paginas' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'sinopsis' => ['nullable', 'string', 'max:2000'],
        ], [
            'autor_id.required' => 'El autor es obligatorio.',
            'autor_id.exists' => 'El autor seleccionado no existe.',
            'titulo.required' => 'El título es obligatorio.',
            'titulo.string' => 'El título debe ser una cadena de texto.',
            'titulo.max' => 'El título no puede superar los 200 caracteres.',
            'isbn.required' => 'El ISBN es obligatorio.',
            'isbn.unique' => 'Ya existe un libro con ese ISBN.',
            'isbn.regex' => 'El ISBN debe tener 10 o 13 dígitos sin guiones.',
            'anio_publicacion.required' => 'El año de publicación es obligatorio.',
            'anio_publicacion.integer' => 'El año de publicación debe ser un número entero.',
            'anio_publicacion.min' => 'El año de publicación debe ser al menos 1000.',
            'anio_publicacion.max' => 'El año de publicación no puede superar el año actual ('.$anioActual.').',
            'paginas.integer' => 'El número de páginas debe ser un número entero.',
            'paginas.min' => 'El número de páginas debe ser al menos 1.',
            'paginas.max' => 'El número de páginas no puede superar 65535.',
            'sinopsis.string' => 'La sinopsis debe ser una cadena de texto.',
            'sinopsis.max' => 'La sinopsis no puede superar los 2000 caracteres.',
        ]);

        $datos['titulo'] = trim($datos['titulo']);
        $datos['isbn'] = trim($datos['isbn']);

        try {
            Libro::create($datos);

            return redirect()
                ->route('libro.index')
                ->with('success', 'Libro creado correctamente.');
        } catch (QueryException $e) {
            return back()
                ->withInput()
                ->with('error', 'No se pudo guardar el libro. Comprueba que el ISBN no esté repetido.');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'No se pudo guardar el libro.');
        }
    }
}
