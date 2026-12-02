@extends('layouts.app')

@section('title', 'Mi cuenta · Biblioteca')
@section('header_title', 'Mi cuenta')
@section('header_subtitle', 'Consulta y actualiza los datos de tu perfil')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <span>{{ __('Dashboard') }}</span>
                        <span class="badge bg-secondary text-uppercase">{{ auth()->user()->role }}</span>
                    </div>

                    <div class="card-body p-4">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <p class="text-muted mb-4">{{ __('You are logged in!') }}</p>

                        <dl class="row mb-4">
                            <dt class="col-sm-3">ID</dt>
                            <dd class="col-sm-9">{{ auth()->user()->id }}</dd>

                            <dt class="col-sm-3">Nombre</dt>
                            <dd class="col-sm-9">{{ auth()->user()->name }}</dd>

                            <dt class="col-sm-3">Correo</dt>
                            <dd class="col-sm-9">{{ auth()->user()->email }}</dd>

                            <dt class="col-sm-3">Rol</dt>
                            <dd class="col-sm-9">{{ auth()->user()->role }}</dd>
                        </dl>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('home.edit') }}" class="btn btn-dark">
                                <i class="bi-pencil-square me-1"></i>Editar perfil
                            </a>

                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('admin.index') }}" class="btn btn-outline-dark">
                                    <i class="bi-shield-lock me-1"></i>Ir al panel de administración
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
