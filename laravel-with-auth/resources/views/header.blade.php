<nav>
    <ul>
        <li><a href="/">Főoldal</a></li>
        <li><a href="/adatbazis">Adatbázis</a></li>
        <li><a href="/kapcsolat">Kapcsolat</a></li>
        <li><a href="/diagram">Diagram</a></li>

        @if (Auth::check())
            <li><a href="/uzenetek">Üzenetek</a></li>

            @if (Auth::user()->role == 1)
                <li><a href="/admin">CRUD</a></li>
            @endif

            <li>
                <form method="POST" action="/logout" style="margin: 0;">
                    @csrf
                    <button type="submit">Kijelentkezés</button>
                </form>
            </li>
        @else
            <li><a href="/login">Bejelentkezés</a></li>
            <li><a href="/register">Regisztráció</a></li>
        @endif
    </ul>
</nav>
