@extends('layouts.auth')

@section('title', 'Login Wilson XD')

@section('content')


    <div class="left">

        <img src="/images/windowsnegro.svg" alt="Windows">

        <h2>Wilson XD</h2>

        <h2 style="font-weight: normal;">
            Para comenzar, haz clic en tu nombre de usuario e ingresa contraseña
        </h2>
    </div>


    <div class="right">

        <div class="form-box">

            <h2>Iniciar sesión</h2>

            @if ($errors->any())
                <p class="error">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="/login">
                @csrf

                <input type="email" name="email" placeholder="Email" required>

                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Entrar</button>
            </form>

            <p style="margin-top:10px;">
                <a href="/register">Crear cuenta</a>
            </p>

        </div>

    </div>

@endsection