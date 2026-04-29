@extends('layouts.auth')

@section('title', 'Registro Wilson XD')

@section('content')


    <div class="left">
        <img src="https://cdn-icons-png.flaticon.com/512/5087/5087579.png" alt="User">

        <h2>Wilson XD</h2>

        <h2 style="font-weight: normal;">
            Crea tu cuenta para comenzar a usar el sistema
        </h2>
    </div>


    <div class="right">

        <div class="form-box">

            <h2>Registro</h2>

            <form method="POST" action="/register">
                @csrf

                <input type="text" name="name" placeholder="Nombre" required>

                <input type="email" name="email" placeholder="Email" required>

                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Registrarse</button>
            </form>

            <p style="margin-top:10px;">
                <a href="/login">Ya tengo cuenta</a>
            </p>

        </div>

    </div>

@endsection