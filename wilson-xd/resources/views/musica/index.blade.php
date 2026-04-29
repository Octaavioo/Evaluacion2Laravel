@extends('layouts.desktop')

@section('title', 'Mi Música')

@section('content')

    <div style="
            position: relative;
            background: rgba(255,255,255,0.85);
            padding: 25px;
            border-radius: 10px;
            max-width: 1100px;
            width: 95%;
            margin: auto;
            min-height: 500px;
        ">


        <a href="/desktop" style="
                position: absolute;
                top: 10px;
                right: 10px;
                width: 28px;
                height: 28px;
                background: red;
                color: white;
                text-align: center;
                line-height: 28px;
                border-radius: 4px;
                font-weight: bold;
                text-decoration: none;
                font-family: Arial;
            ">
            X
        </a>

        <h2>🎧 Mi Biblioteca</h2>

        <hr>

        @if(count($songs) == 0)
            <p style="color:#555;">No tienes canciones aún.</p>
        @endif

        @foreach($songs as $song)
            <div style="
                            background: white;
                            padding: 12px;
                            margin-bottom: 10px;
                            border-radius: 8px;
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                        ">

                <div>
                    <strong>{{ $song->title }}</strong><br>
                    <small style="color:gray;">{{ $song->artist }}</small>
                </div>

                <form method="POST" action="/musica/remove/{{ $song->id }}">
                    @csrf
                    <button style="
                                    background: #ff3b3b;
                                    color: white;
                                    border: none;
                                    padding: 6px 10px;
                                    border-radius: 6px;
                                    cursor: pointer;
                                ">
                        🗑️ Eliminar
                    </button>
                </form>

            </div>
        @endforeach

    </div>

@endsection