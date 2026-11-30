<x-mainpage>

    <h1>Új notebook felvétele</h1>

    <p><a href="{{ route('crud.admin') }}">Vissza a listához</a></p>

    <style>
    input[type="number"] {
        color: #000000 !important;
        background-color: #ffffff !important;
    }
    </style>

    <form action="{{ route('crud.store') }}" method="POST">
        @csrf

        <p>
            <label>Gyártó</label>
            <input type="text" name="gyarto" value="{{ old('gyarto') }}" required>
            @error('gyarto')
                <small style="color: #ff6b6b; display: block;">{{ $message }}</small>
            @enderror
        </p>
        <p>
            <label>Típus</label>
            <input type="text" name="tipus" value="{{ old('tipus') }}" required>
            @error('tipus')
                <small style="color: #ff6b6b; display: block;">{{ $message }}</small>
            @enderror
        </p>
        <p>
            <label>Kijelző</label>
            <input type="number" name="kijelzo" value="{{ old('kijelzo', 0) }}" min="1" required>
        </p>
        <p>
            <label>Memória</label>
            <input type="number" name="memoria" value="{{ old('memoria', 0) }}" min="1" required>
        </p>
        <p>
            <label>Merevlemez</label>
            <input type="number" name="merevlemez" value="{{ old('merevlemez', 0) }}" min="1" required>
        </p>
        <p>
            <label>Videóvezérlő</label>
            <input type="text" name="videovezerlo" value="{{ old('videovezerlo') }}" required>
            @error('videovezerlo')
                <small style="color: #ff6b6b; display: block;">{{ $message }}</small>
            @enderror
        </p>
        <p>
            <label>Processzor</label>
            <select name="processzorid">
                <option value="">-- Nincs megadva --</option>
                @foreach ($processzor as $proc)
                    <option value="{{ $proc->id }}" @selected(old('processzorid') == $proc->id)>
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
                    <option value="{{ $op->id }}" @selected(old('oprendszerid') == $op->id)>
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
            <input type="number" name="ar" value="{{ old('ar', 0) }}" min="1" required>
        </p>
        <p>
            <label>Készlet (db)</label>
            <input type="number" name="db" value="{{ old('db', 0) }}" min="0" required>
        </p>

        <button type="submit">Mentés</button>
    </form>

</x-mainpage>