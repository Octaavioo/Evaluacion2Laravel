@extends('layouts.desktop')

@section('title', 'Lares Downloads')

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

        <h2>🎵 Lares Downloads</h2>

        <p>Uso de disco: {{ $user->songs()->count() }} / 3</p>

        <hr>

        <table width="100%" cellspacing="0" cellpadding="10" style="background:white; border-radius:8px;">
            <thead style="background:#1e5eff; color:white;">
                <tr>
                    <th>Título</th>
                    <th>Artista</th>
                    <th>Fecha creación</th>
                    <th>Descargar</th>
                </tr>
            </thead>

            <tbody>
                @foreach($songs as $song)
                    <tr style="text-align:center; border-bottom:1px solid #ddd;">
                        <td>{{ $song->title }}</td>
                        <td>{{ $song->artist }}</td>
                        <td>{{ $song->created_at ?? '2026-01-01' }}</td>

                        <td>
                            @if($user->songs->contains($song->id))
                                ✔
                            @else
                                <form method="POST" action="/download/{{ $song->id }}">
                                    @csrf
                                    <button style="
                                                            background:#1e5eff;
                                                            color:white;
                                                            border:none;
                                                            padding:5px 10px;
                                                            border-radius:6px;
                                                            cursor:pointer;
                                                        ">
                                        Descargar
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

    </div>

@endsection