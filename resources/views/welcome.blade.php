<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Board</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: black;
            color: #fff;
            font-family: 'Inter', system-ui, sans-serif;
            height: 100vh;
            overflow: hidden;
        }

        .background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('{{ asset('img/ohaha.jpg') }}') center/cover no-repeat;
            filter: blur(1px);
            z-index: 0;
            transform: scale(1.1);
        }

        header {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 24px 40px;
            background: rgba(0, 0, 0, 0.3);
        }

        header a {
            color: #fff;
            text-decoration: none;
            padding: 8px 18px;
            border: 1px solid #fff;
            border-radius: 6px;
            margin-left: 10px;
            transition: all 0.3s ease;
        }

        header a:hover {
            background-color: #e63946;
            border-color: #e63946;
        }

        main {
            position: relative;
            z-index: 1;
            height: calc(100vh - 100px);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .content {
            text-align: center;
            background: rgba(0, 0, 0, 0.4);
            padding: 40px 60px;
            border-radius: 12px;
        }

        footer {
            position: relative;
            z-index: 1;
            text-align: center;
            color: #aaa;
            padding: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="background"></div>

    <header>
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
    </header>
</body>
</html>
