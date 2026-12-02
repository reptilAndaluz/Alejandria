@extends('layouts.app')

@section('title', 'Nuevo libro · Biblioteca')
@section('header_title', 'Nuevo libro')
@section('header_subtitle', 'Da de alta un nuevo libro en el catálogo')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                @if ($autores->isEmpty())
                    <div class="alert alert-warning" role="alert">
                        Debes registrar al menos un autor antes de dar de alta un libro.
                        <a href="{{ route('autor.create') }}" class="alert-link">Crear autor ahora</a>.
                    </div>
                @endif

                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">Datos del libro</div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('libro.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="autor_id" class="form-label">Autor *</label>
                                <select id="autor_id" name="autor_id" class="form-select @error('autor_id') is-invalid @enderror" required>
                                    <option value="">Selecciona un autor...</option>
                                    @foreach ($autores as $autor)
                                        <option value="{{ $autor->id }}" {{ old('autor_id') == $autor->id ? 'selected' : '' }}>
                                            {{ $autor->apellidos }}, {{ $autor->nombre }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('autor_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título *</label>
                                <input id="titulo" type="text" name="titulo" maxlength="200" class="form-control @error('titulo') is-invalid @enderror" value="{{ old('titulo') }}" required>

                                @error('titulo')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="isbn" class="form-label">ISBN *</label>
                                    <input id="isbn" type="text" name="isbn" maxlength="13" placeholder="10 o 13 dígitos sin guiones" class="form-control @error('isbn') is-invalid @enderror" value="{{ old('isbn') }}" required>

                                    @error('isbn')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="anio_publicacion" class="form-label">Año *</label>
                                    <input id="anio_publicacion" type="number" name="anio_publicacion" min="1000" max="{{ date('Y') }}" class="form-control @error('anio_publicacion') is-invalid @enderror" value="{{ old('anio_publicacion') }}" required>

                                    @error('anio_publicacion')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="paginas" class="form-label">Páginas</label>
                                    <input id="paginas" type="number" name="paginas" min="1" max="65535" class="form-control @error('paginas') is-invalid @enderror" value="{{ old('paginas') }}">

                                    @error('paginas')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="sinopsis" class="form-label">Sinopsis</label>
                                <textarea id="sinopsis" name="sinopsis" rows="4" maxlength="2000" class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis') }}</textarea>

                                @error('sinopsis')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-dark" {{ $autores->isEmpty() ? 'disabled' : '' }}>
                                    Guardar libro
                                </button>
                                <a href="{{ route('libro.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
