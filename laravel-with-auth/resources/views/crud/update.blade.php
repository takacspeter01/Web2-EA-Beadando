<x-mainpage>

    <h1>Notebook szerkesztése</h1>

    <p><a href="{{ route('crud.admin') }}">Vissza a listához</a></p>
    
    <style>
    input[type="number"] {
        color: #000000 !important;
        background-color: #ffffff !important;
    }
    </style>

    <form action="{{ route('crud.update', $gep->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label>Gyártó</label>
            <input type="text" name="gyarto" value="{{ old('gyarto', $gep->gyarto) }}" required>
            @error('gyarto')
                <small style="color: #ff6b6b; display: block;">{{ $message }}</small>
            @enderror
        </p>
        <p>
            <label>Típus</label>
            <input type="text" name="tipus" value="{{ old('tipus', $gep->tipus) }}" required>
            @error('tipus')
                <small style="color: #ff6b6b; display: block;">{{ $message }}</small>
            @enderror
        </p>
        <p>
            <label>Kijelző</label>
            <input type="number" name="kijelzo" value="{{ old('kijelzo', $gep->kijelzo) }}" min="1" required>
        </p>
        <p>
            <label>Memória</label>
            <input type="number" name="memoria" value="{{ old('memoria', $gep->memoria) }}" min="1" required>
        </p>
        <p>
            <label>Merevlemez</label>
            <input type="number" name="merevlemez" value="{{ old('merevlemez', $gep->merevlemez) }}" min="1" required>
        </p>
        <p>
            <label>Videóvezérlő</label>
            <input type="text" name="videovezerlo" value="{{ old('videovezerlo', $gep->videovezerlo) }}" required>
            @error('gyarto')
                <small style="color: #ff6b6b; display: block;">{{ $message }}</small>
            @enderror
        </p>
        <p>
            <label>Processzor</label>
            <select name="processzorid">
                <option value="">-- Nincs megadva --</option>
                @foreach ($processzor as $proc)
                    <option value="{{ $proc->id }}" @selected(old('processzorid', $gep->processzorid) == $proc->id)>
                        {{ $proc->gyarto }} {{ $proc->tipus }}
                    </option>
                @endforeach
            </select>
            @error('processzorid')
                <small style="color: #ff6b6b; display: block;">{{ $message }}</small>
            @enderror
        </p>
        <p>
            <label>Operációs rendszer</label>
            <select name="oprendszerid">
                <option value="">-- Nincs megadva --</option>
                @foreach ($oprendszer as $op)
                    <option value="{{ $op->id }}" @selected(old('oprendszerid', $gep->oprendszerid) == $op->id)>
                        {{ $op->nev }}
                    </option>
                @endforeach
            </select>
            @error('oprendszerid')
                <small style="color: #ff6b6b; display: block;">{{ $message }}</small>
            @enderror
        </p>
        <p>
            <label>Ár (Ft)</label>
            <input type="number" name="ar" value="{{ old('ar', $gep->ar) }}" min="1" required>
        </p>
        <p>
            <label>Készlet (db)</label>
            <input type="number" name="db" value="{{ old('db', $gep->db) }}" min="0" required>
        </p>

        <button type="submit">Frissítés</button>
    </form>

</x-mainpage>