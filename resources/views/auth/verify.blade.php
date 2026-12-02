@extends('layouts.app')

@section('title', 'Verificar correo · Biblioteca')
@section('header_title', 'Verificar correo electrónico')
@section('header_subtitle', 'Confirma tu dirección de correo para activar todas las funciones')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">{{ __('Verify Your Email Address') }}</div>

                    <div class="card-body p-4">
                        @if (session('resent'))
                            <div class="alert alert-success" role="alert">
                                {{ __('A fresh verification link has been sent to your email address.') }}
                            </div>
                        @endif

                        <p>{{ __('Before proceeding, please check your email for a verification link.') }}</p>
                        <p class="mb-0">
                            {{ __('If you did not receive the email') }},
                            <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('click here to request another') }}</button>.
                            </form>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
