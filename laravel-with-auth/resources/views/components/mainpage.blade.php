<!DOCTYPE html>
<html lang="hu">
<head>
    <title>Notebook adatbázis</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="stylesheet" href="{{ asset('dimensions/assets/css/main.css') }}" />
    <noscript>
        <link rel="stylesheet" href="{{ asset('dimensions/assets/css/noscript.css') }}" />
    </noscript>
</head>

<body>
    <div id="wrapper">

        <header id="header">
            <div class="logo">
                <span class="icon solid fa-laptop"></span>
            </div>

            @if (request()->routeIs('home'))
    <div class="content">
        <div class="inner">
            <h1>Notebook adatbázis</h1>
            <p>
                Fedezze fel a notebookok világát!<br />
                Tekintse meg a különböző gyártók laptopjait,
                műszaki adatait, processzorait,
                operációs rendszereit és árait.
            </p>
        </div>
    </div>
            @endif
            @include('header')
        </header>

        <section style="width: 100%; max-width: 1100px;">
            {{ $slot }}
        </section>

        <footer id="footer">
           <p class="copyright">Csizik Dávid – IVHVX8, Takács Péter – OE09T3</a></p>
        </footer>

    </div>

    <div id="bg"></div>
</body>
</html>
