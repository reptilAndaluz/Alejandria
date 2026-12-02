@extends('layouts.app')

@section('title', 'Inicio · Biblioteca')
@section('header_title', 'Catálogo de la Biblioteca')
@section('header_subtitle', 'Descubre los libros y autores disponibles en nuestra biblioteca')

@section('content')
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-3">
            @if ($libros->isEmpty())
                <div class="text-center py-5">
                    <i class="bi-book display-4 text-muted"></i>
                    <h2 class="h4 mt-3">Todavía no hay libros en el catálogo</h2>
                    <p class="text-muted mb-4">Cuando el administrador dé de alta libros aparecerán aquí.</p>
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('libro.create') }}" class="btn btn-dark">
                                <i class="bi-plus-lg me-1"></i>Dar de alta el primer libro
                            </a>
                        @endif
                    @endauth
                </div>
            @else
                <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 justify-content-center">
                    @foreach ($libros as $libro)
                        <div class="col mb-5">
                            <div class="card h-100 shadow-sm">
                                <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">
                                    {{ $libro->anio_publicacion }}
                                </div>
                                <div class="card-body p-4 d-flex flex-column">
                                    <h5 class="fw-bolder mb-1">{{ $libro->titulo }}</h5>
                                    <p class="text-muted small mb-2">
                                        {{ $libro->autor->nombre }} {{ $libro->autor->apellidos }}
                                    </p>
                                    @if ($libro->sinopsis)
                                        <p class="card-text small text-secondary flex-grow-1">
                                            {{ \Illuminate\Support\Str::limit($libro->sinopsis, 120) }}
                                        </p>
                                    @endif
                                </div>
                                <div class="card-footer p-3 pt-0 border-top-0 bg-transparent small text-muted">
                                    <div>ISBN: <code>{{ $libro->isbn }}</code></div>
                                    @if ($libro->paginas)
                                        <div>{{ $libro->paginas }} páginas</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
