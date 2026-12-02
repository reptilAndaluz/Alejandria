@extends('layouts.app')

@section('title', 'Panel de administración · Biblioteca')
@section('header_title', 'Panel de administración')
@section('header_subtitle', 'Gestión de libros, autores y usuarios de la biblioteca')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bolder">
                            <i class="bi-book me-2"></i>Libros
                        </h5>
                        <p class="card-text text-muted">
                            Alta, edición y baja de los libros disponibles en el catálogo.
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 pb-3">
                        <span class="badge bg-secondary">Próximamente</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bolder">
                            <i class="bi-feather me-2"></i>Autores
                        </h5>
                        <p class="card-text text-muted">
                            Alta y gestión de autores vinculados a los libros de la biblioteca.
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 pb-3">
                        <span class="badge bg-secondary">Próximamente</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bolder">
                            <i class="bi-people me-2"></i>Usuarios
                        </h5>
                        <p class="card-text text-muted mb-2">
                            Usuarios registrados: <strong>{{ $usersCount }}</strong>
                        </p>
                        <p class="card-text text-muted mb-0">
                            Administradores: <strong>{{ $adminsCount }}</strong>
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 pb-3">
                        <span class="badge bg-dark">Rol activo: {{ auth()->user()->role }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
