<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return view('admin.index', [
            'usersCount' => User::count(),
            'adminsCount' => User::where('role', 'admin')->count(),
        ]);
    }
}
