<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Wilson XD - Desktop')</title>

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            font-family: Arial, sans-serif;
        }


        body {
            background-image: url('{{ asset("images/" . (Auth::user()->wallpaper ?? "FTQC54VKVZETPOVRR3QYMJQZYA.avif")) }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }


        .desktop {
            padding: 40px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            position: relative;
            height: 100%;
        }


        .icon {
            width: 90px;
            text-align: center;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            margin: 0 auto 8px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            transition: 0.2s;
        }

        .icon:hover .icon-box {
            background: rgba(30, 94, 255, 0.5);
            transform: scale(1.05);
        }

        .icon-label {
            font-size: 13px;
            text-shadow: 1px 1px 2px black;
        }


        .bottom-bar {
            height: 40px;
            background: #1e5eff;
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding-right: 15px;
            box-sizing: border-box;
        }

        .logout {
            color: white;
            text-decoration: none;
            background: rgba(255, 0, 0, 0.45);
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
        }


        .desktop-avatar {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 20;
        }

        .desktop-avatar img {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>

<body>


    <div class="desktop-avatar">
        <img src="/images/{{ Auth::user()->avatar ?? 'avatar1.PNG' }}">
    </div>

    <div class="desktop">
        @yield('content')
    </div>

    <div class="bottom-bar">
        <a class="logout" href="/logout">Cerrar sesión</a>
    </div>

</body>

</html>