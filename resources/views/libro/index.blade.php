@extends('layouts.app')

@section('title', 'Libros · Biblioteca')
@section('header_title', 'Libros')
@section('header_subtitle', 'Listado de libros registrados en la biblioteca')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary">
                <i class="bi-arrow-left me-1"></i>Volver al panel
            </a>
            <a href="{{ route('libro.create') }}" class="btn btn-dark">
                <i class="bi-plus-lg me-1"></i>Nuevo libro
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                @if ($libros->isEmpty())
                    <p class="text-muted text-center py-5 mb-0">No hay libros registrados todavía.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Título</th>
                                    <th>Autor</th>
                                    <th>ISBN</th>
                                    <th class="text-center">Año</th>
                                    <th class="text-center">Páginas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($libros as $libro)
                                    <tr>
                                        <td class="fw-semibold">{{ $libro->titulo }}</td>
                                        <td>{{ $libro->autor->nombre }} {{ $libro->autor->apellidos }}</td>
                                        <td><code>{{ $libro->isbn }}</code></td>
                                        <td class="text-center">{{ $libro->anio_publicacion }}</td>
                                        <td class="text-center">{{ $libro->paginas ?? '—' }}</td>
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
