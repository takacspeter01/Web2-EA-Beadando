<x-mainpage>

    <h1>Notebookok kezelése</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <p>
        <a href="{{ route('crud.create') }}">Új notebook hozzáadása</a>
    </p>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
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
                    <th colspan="2">Műveletek</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($gepek as $gep)
                    <tr>
                        <td>{{ $gep->id }}</td>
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
                        <td>
                            <a href="{{ route('crud.edit', $gep->id) }}">Edit</a>
                        </td>
                        <td>
                            <form action="{{ route('crud.destroy', $gep->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Biztosan törlöd ezt a gépet?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="13">Nincs még gép az adatbázisban.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-mainpage>