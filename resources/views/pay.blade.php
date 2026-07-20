<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="icon" href="/image/favicon.ico" />
    <title>{{$is_valid ? '🎉 Платёж успешно прошёл!' : '❌ Платёж не верный или просрочен!'}}</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            height: 100vh;
        }
        .grid {
            display: grid;
            justify-content: center;
            align-items: center;
            height: 100%;
        }
        .text-5xl {
            font-size: 5em;
            margin: 0;
        }
        .text-center {text-align: center}
        .btn {
            background-color: #810100;
            color: #fff;
            text-decoration: none;
            padding: 15px 30px;
        }
        .btn:hover {
            background-color: #818b69;
        }
    </style>
</head>
<body>
    <div class="grid gap-4 bg-[#fff] pt-6 w-90 rounded">
        @if ($is_valid)
            <div class="text-center">
                <p class="text-5xl">🎉</p>
                <h2 style="margin-bottom: 40px">Платёж успешно прошёл!</h2>
                <a href="{{$place}}" class="btn">Забрать билет себе</a>
            </div>
        @else
            <div class="text-center">
                <p class="text-5xl">❌</p>
                <h2 style="color:red">Платёж не верный или просрочен!</h2>
            </div>
        @endif
    </div>
</body>
</html>