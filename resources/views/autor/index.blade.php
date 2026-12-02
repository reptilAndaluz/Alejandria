@extends('layouts.app')

@section('title', 'Autores · Biblioteca')
@section('header_title', 'Autores')
@section('header_subtitle', 'Listado de autores registrados en la biblioteca')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary">
                <i class="bi-arrow-left me-1"></i>Volver al panel
            </a>
            <a href="{{ route('autor.create') }}" class="btn btn-dark">
                <i class="bi-plus-lg me-1"></i>Nuevo autor
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                @if ($autores->isEmpty())
                    <p class="text-muted text-center py-5 mb-0">No hay autores registrados todavía.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Apellidos</th>
                                    <th>Nacionalidad</th>
                                    <th>Fecha de nacimiento</th>
                                    <th class="text-center">Libros</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($autores as $autor)
                                    <tr>
                                        <td>{{ $autor->nombre }}</td>
                                        <td>{{ $autor->apellidos }}</td>
                                        <td>{{ $autor->nacionalidad ?? '—' }}</td>
                                        <td>{{ $autor->fecha_nacimiento ? $autor->fecha_nacimiento->format('d/m/Y') : '—' }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">{{ $autor->libros_count }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
