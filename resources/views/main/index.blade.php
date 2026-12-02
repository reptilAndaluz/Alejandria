@extends('layouts.app')

@section('title', 'Inicio · Biblioteca')
@section('header_title', 'Catálogo de la Biblioteca')
@section('header_subtitle', 'Descubre libros disponibles, novedades y recomendaciones')

@section('content')
    <!-- Section-->
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                <div class="col mb-5">
                    <div class="card h-100">
                        <!-- Status badge-->
                        <div class="badge bg-success text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Disponible</div>
                        <!-- Book cover-->
                        <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg&text=Portada" alt="Portada del libro" />
                        <!-- Book details-->
                        <div class="card-body p-4">
                            <div class="text-center">
                                <h5 class="fw-bolder">El Quijote</h5>
                                <span class="text-muted">Miguel de Cervantes</span>
                            </div>
                        </div>
                        <!-- Book actions-->
                        <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                            <div class="text-center">
                                <a class="btn btn-outline-dark mt-auto" href="#!">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-5">
                    <div class="card h-100">
                        <div class="badge bg-success text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Disponible</div>
                        <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg&text=Portada" alt="Portada del libro" />
                        <div class="card-body p-4">
                            <div class="text-center">
                                <h5 class="fw-bolder">Cien años de soledad</h5>
                                <div class="d-flex justify-content-center small text-warning mb-2">
                                    <div class="bi-star-fill"></div>
                                    <div class="bi-star-fill"></div>
                                    <div class="bi-star-fill"></div>
                                    <div class="bi-star-fill"></div>
                                    <div class="bi-star-fill"></div>
                                </div>
                                <span class="text-muted">Gabriel García Márquez</span>
                            </div>
                        </div>
                        <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                            <div class="text-center">
                                <a class="btn btn-outline-dark mt-auto" href="#!">Solicitar préstamo</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-5">
                    <div class="card h-100">
                        <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Prestado</div>
                        <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg&text=Portada" alt="Portada del libro" />
                        <div class="card-body p-4">
                            <div class="text-center">
                                <h5 class="fw-bolder">La sombra del viento</h5>
                                <span class="text-muted">Carlos Ruiz Zafón</span>
                            </div>
                        </div>
                        <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                            <div class="text-center">
                                <a class="btn btn-outline-dark mt-auto" href="#!">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-5">
                    <div class="card h-100">
                        <div class="badge bg-success text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Disponible</div>
                        <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg&text=Portada" alt="Portada del libro" />
                        <div class="card-body p-4">
                            <div class="text-center">
                                <h5 class="fw-bolder">1984</h5>
                                <div class="d-flex justify-content-center small text-warning mb-2">
                                    <div class="bi-star-fill"></div>
                                    <div class="bi-star-fill"></div>
                                    <div class="bi-star-fill"></div>
                                    <div class="bi-star-fill"></div>
                                    <div class="bi-star-fill"></div>
                                </div>
                                <span class="text-muted">George Orwell</span>
                            </div>
                        </div>
                        <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                            <div class="text-center">
                                <a class="btn btn-outline-dark mt-auto" href="#!">Solicitar préstamo</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
