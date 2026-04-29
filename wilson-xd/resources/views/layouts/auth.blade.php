<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f2f2f2;
        }


        .bar {
            height: 35px;
            background: #1e5eff;
        }


        .container {
            flex: 1;
            display: flex;
        }


        .left {
            width: 50%;
            background: #e9f0ff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .left img {
            width: 180px;
            margin-bottom: 20px;
        }


        .right {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
        }


        .form-box {
            width: 320px;
            padding: 25px;
            border-radius: 12px;
            background: #f8f9ff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .form-box input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .form-box button {
            width: 100%;
            padding: 10px;
            background: #1e5eff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
        }

        .form-box button:hover {
            background: #0f44c7;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="bar"></div>

    <div class="container">
        @yield('content')
    </div>

    <div class="bar"></div>

</body>

</html>