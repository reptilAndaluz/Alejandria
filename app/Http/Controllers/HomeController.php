<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Throwable;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function home(): View
    {
        return view('home.home');
    }

    public function edit(): View
    {
        return view('home.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'max:255', 'email'],
            'current_password' => ['nullable', 'current_password'],
            'password' => ['nullable', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'name.max' => 'El nombre no puede superar los 255 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.max' => 'El correo electrónico no puede superar los 255 caracteres.',
            'email.email' => 'Introduce una dirección de correo electrónico válida.',
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $user->name = $request->name;

        if ($request->email != $user->email) {
            $user->email = $request->email;
            $user->email_verified_at = null;
        }

        if ($request->password != null && $request->current_password != null) {
            $user->password = Hash::make($request->password);
        }

        try {
            $user->save();

            return redirect()->route('home')->with('success', 'El usuario se ha modificado correctamente.');
        } catch (QueryException $e) {
            return back()
                ->withInput()
                ->with('error', 'No se pudo modificar el usuario. Comprueba que el correo no esté repetido.');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'No se ha podido modificar el usuario.');
        }
    }
}
