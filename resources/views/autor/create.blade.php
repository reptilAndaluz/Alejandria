@extends('layouts.app')

@section('title', 'Nuevo autor · Biblioteca')
@section('header_title', 'Nuevo autor')
@section('header_subtitle', 'Da de alta un nuevo autor en la biblioteca')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">Datos del autor</div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('autor.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre *</label>
                                <input id="nombre" type="text" name="nombre" maxlength="100" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required autofocus>

                                @error('nombre')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="apellidos" class="form-label">Apellidos *</label>
                                <input id="apellidos" type="text" name="apellidos" maxlength="150" class="form-control @error('apellidos') is-invalid @enderror" value="{{ old('apellidos') }}" required>

                                @error('apellidos')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nacionalidad" class="form-label">Nacionalidad</label>
                                <input id="nacionalidad" type="text" name="nacionalidad" maxlength="60" class="form-control @error('nacionalidad') is-invalid @enderror" value="{{ old('nacionalidad') }}">

                                @error('nacionalidad')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                                <input id="fecha_nacimiento" type="date" name="fecha_nacimiento" class="form-control @error('fecha_nacimiento') is-invalid @enderror" value="{{ old('fecha_nacimiento') }}">

                                @error('fecha_nacimiento')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-dark">Guardar autor</button>
                                <a href="{{ route('autor.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
