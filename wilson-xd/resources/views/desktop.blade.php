@extends('layouts.desktop')

@section('title', 'Wilson XD - Desktop')

@section('content')


    <div style="
                position: absolute;
                top: 10px;
                right: 10px;
                z-index: 10;
            ">
        <img src="/images/{{ $user->avatar ?? 'avatar1.PNG' }}" style="
                    width: 55px;
                    height: 55px;
                    border-radius: 50%;
                    border: 2px solid white;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.5);
                ">
    </div>


    <div style="
                position: absolute;
                top: 20px;
                left: 20px;
                display: flex;
                gap: 25px;
                z-index: 2;
            ">

        <a class="icon" href="/lares-downloads" style="text-decoration:none; color:white;">
            <div class="icon-box">🎵</div>
            <div class="icon-label">Lares Download</div>
        </a>

        <a class="icon" href="/panel" style="text-decoration:none; color:white;">
            <div class="icon-box">⚙️</div>
            <div class="icon-label">Panel de control</div>
        </a>

        <a class="icon" href="/musica" style="text-decoration:none; color:white;">
            <div class="icon-box">🎶</div>
            <div class="icon-label">Música</div>
        </a>

    </div>

@endsection