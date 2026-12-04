<x-mainpage>

    <h1>Beérkezett üzenetek</h1>
    <p>Fordított időrendben (a legfrissebb üzenet van elöl).</p>

    @if ($uzenetek->isEmpty())
        <p>Még nem érkezett üzenet az adatbázisba.</p>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Küldés ideje</th>
                        <th>Név</th>
                        <th>E-mail</th>
                        <th>Tárgy</th>
                        <th>Üzenet</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($uzenetek as $item)
                        <tr>
                            <td>{{ $item->created_at->format('Y. m. d. H:i:s') }}</td>
                            <td>{{ $item->nev }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->targy }}</td>
                            <td>{{ $item->uzenet }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</x-mainpage>