<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Exception;
use Illuminate\View\View;

class MainController extends Controller
{
    public function index(): View
    {
        try {
            $libros = Libro::with('autor')
                ->orderBy('titulo')
                ->get();
        } catch (Exception $e) {
            $libros = collect();
        }

        return view('main.index', ['libros' => $libros]);
    }
}
