<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.index', [
            'autoresCount' => Autor::count(),
            'librosCount' => Libro::count(),
            'usersCount' => User::count(),
            'adminsCount' => User::where('role', 'admin')->count(),
        ]);
    }
}
