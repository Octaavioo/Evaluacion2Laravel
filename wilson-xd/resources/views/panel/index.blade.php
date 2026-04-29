@extends('layouts.desktop')

@section('title', 'Panel de Control')

@section('content')

    <div style="
            position: relative;
            background: rgba(255,255,255,0.90);
            padding: 25px;
            border-radius: 12px;
            max-width: 900px;
            width: 95%;
            margin: auto;
            min-height: 550px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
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

        <h2>⚙️ Panel de Control</h2>
        <h3>👤 {{ $user->name }}</h3>

        <hr>

        <form method="POST" action="/panel/update">
            @csrf


            <h3 style="color:#1e5eff;">👤 Avatar de perfil</h3>

            <div style="display:flex; gap:20px; margin-bottom:25px;">


                <label style="background:#f5f5f5; padding:10px; border-radius:10px; text-align:center; cursor:pointer;">
                    <input type="radio" name="avatar" value="avatar1.PNG">
                    <img src="/images/avatar1.PNG" style="
                            width:90px;
                            height:90px;
                            border-radius:50%;
                            border:2px solid #1e5eff;
                        ">
                    <p>Avatar 1</p>
                </label>


                <label style="background:#f5f5f5; padding:10px; border-radius:10px; text-align:center; cursor:pointer;">
                    <input type="radio" name="avatar" value="avatar2.PNG">
                    <img src="/images/avatar2.PNG" style="
                            width:90px;
                            height:90px;
                            border-radius:50%;
                            border:2px solid #1e5eff;
                        ">
                    <p>Avatar 2</p>
                </label>

            </div>

            <hr>


            <h3 style="color:#1e5eff;">🖥️ Fondo de escritorio</h3>

            <div style="display:flex; gap:15px; flex-wrap:wrap; margin-bottom:25px;">


                <label style="cursor:pointer; text-align:center;">
                    <input type="radio" name="wallpaper" value="FTQC54VKVZETPOVRR3QYMJQZYA.avif">
                    <img src="/images/FTQC54VKVZETPOVRR3QYMJQZYA.avif" style="
                            width:240px;
                            border-radius:10px;
                            border:2px solid #1e5eff;
                        ">
                    <p>🟦 Windows XP</p>
                </label>


                <label style="cursor:pointer; text-align:center;">
                    <input type="radio" name="wallpaper" value="Tux_vs_winodws.webp">
                    <img src="/images/Tux_vs_winodws.webp" style="
                            width:240px;
                            border-radius:10px;
                            border:2px solid #1e5eff;
                        ">
                    <p>🐧 Linux amenazando</p>
                </label>


                <label style="cursor:pointer; text-align:center;">
                    <input type="radio" name="wallpaper" value="windows-10-negro-4466.webp">
                    <img src="/images/windows-10-negro-4466.webp" style="
                            width:240px;
                            border-radius:10px;
                            border:2px solid #1e5eff;
                        ">
                    <p>🖤 Windows Pro</p>
                </label>

            </div>


            <button type="submit" style="
                    background:#1e5eff;
                    color:white;
                    border:none;
                    padding:12px;
                    border-radius:8px;
                    cursor:pointer;
                    width:100%;
                    font-weight:bold;
                ">
                💾 Guardar configuración
            </button>

        </form>

    </div>

@endsection