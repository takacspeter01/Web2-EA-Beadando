<x-mainpage>

    <h1>Notebook adatbázis</h1>

    <p>Az adatbázisban található notebookok és műszaki adataik.</p>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Gyártó</th>
                    <th>Típus</th>
                    <th>Kijelző</th>
                    <th>Memória</th>
                    <th>Merevlemez</th>
                    <th>Videóvezérlő</th>
                    <th>Processzor</th>
                    <th>Operációs rendszer</th>
                    <th>Ár (Ft)</th>
                    <th>Készlet (db)</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($gepek as $gep)
                    <tr>
                        <td>{{ $gep->gyarto }}</td>
                        <td>{{ $gep->tipus }}</td>
                        <td>{{ $gep->kijelzo }}</td>
                        <td>{{ $gep->memoria }}</td>
                        <td>{{ $gep->merevlemez }}</td>
                        <td>{{ $gep->videovezerlo }}</td>
                        <td>
                            {{ $gep->processzor?->gyarto }}
                            {{ $gep->processzor?->tipus }}
                        </td>
                        <td>{{ $gep->oprendszer?->nev }}</td>
                        <td>{{ number_format($gep->ar, 0, ',', ' ') }}</td>
                        <td>{{ $gep->db }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-mainpage>
