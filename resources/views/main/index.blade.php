@extends('layouts.app')

@section('title', 'Inicio · Biblioteca')
@section('header_title', 'Biblioteca')
@section('header_subtitle', 'Aplicación de gestión de autores y libros')

@section('content')
    <section class="py-5">
        <div class="container px-4 px-lg-5 my-4">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bolder mb-3">Bienvenido a la Biblioteca</h2>
                    <p class="lead text-muted mb-4">
                        Desde aquí el administrador puede gestionar el alta y consulta de autores y libros.
                    </p>

                    @auth
                        @if (auth()->user()->role === 'admin')
                            <div class="d-flex justify-content-center flex-wrap gap-2">
                                <a href="{{ route('admin.index') }}" class="btn btn-dark">
                                    <i class="bi-shield-lock me-1"></i>Ir al panel de administración
                                </a>
                                <a href="{{ route('autor.index') }}" class="btn btn-outline-dark">
                                    Autores
                                </a>
                                <a href="{{ route('libro.index') }}" class="btn btn-outline-dark">
                                    Libros
                                </a>
                            </div>
                        @else
                            <a href="{{ route('home') }}" class="btn btn-dark">
                                <i class="bi-person-circle me-1"></i>Mi cuenta
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-dark">
                            <i class="bi-box-arrow-in-right me-1"></i>Iniciar sesión
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection
