<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Wilson XD</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }


        .desktop {
            width: 100vw;
            height: 100vh;
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }


        .icons {
            display: flex;
            gap: 25px;
            padding: 20px;
        }

        .icon {
            width: 90px;
            text-align: center;
            color: white;
            cursor: pointer;
            text-decoration: none;
        }

        .icon img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .icon p {
            margin-top: 5px;
            font-size: 14px;
        }


        .taskbar {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50px;
            background: rgba(0, 0, 0, 0.75);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 15px;
            color: white;
        }

        .taskbar a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
        }


        .window {
            margin: 20px;
            background: rgba(255, 255, 255, 0.9);
            padding: 15px;
            border-radius: 8px;
            max-width: 600px;
        }
    </style>
</head>

<body>

    <div class="desktop" style="background-image: url('{{ auth()->user()->wallpaper ?? '/images/default.jpg' }}');">


        <div>
            @yield('content')
        </div>


        <div class="icons">


            <a href="/lares-downloads" class="icon">
                <img src="/images/lares.png" alt="Lares">
                <p>Lares</p>
            </a>


            <a href="/musica" class="icon">
                <img src="/images/music.png" alt="Música">
                <p>Música</p>
            </a>


            <a href="/panel" class="icon">
                <img src="/images/panel.png" alt="Panel">
                <p>Panel</p>
            </a>

        </div>


        <div class="taskbar">

            <div>
                <a href="/desktop">🏠 Inicio</a>
                <a href="/lares-downloads">Lares</a>
                <a href="/musica">Música</a>
                <a href="/panel">Panel</a>
            </div>

            <div>
                <a href="/logout">🚪 Cerrar sesión</a>
            </div>

        </div>

    </div>

</body>

</html>