<x-mainpage>

    <h1>Kapcsolat</h1>
    <p>Írj üzenetet az oldal tulajdonosának az alábbi űrlapon.</p>

    <style>
        .field-error {
            color: #ff6b6b;
            font-size: 0.9em;
            display: block;
            margin-top: 4px;
        }
        .alert-success {
            background-color: #e6f7ed;
            color: #14532d;
            border: 1px solid #16a34a;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 16px;
        }
    </style>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('kapcsolat.store') }}" method="POST" novalidate>
        @csrf

        <p>
            <label>Név</label>
            <input type="text" name="nev" value="{{ old('nev') }}">
            @error('nev')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>E-mail cím</label>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Tárgy</label>
            <input type="text" name="targy" value="{{ old('targy') }}">
            @error('targy')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Üzenet</label>
            <textarea name="uzenet" rows="5">{{ old('uzenet') }}</textarea>
            @error('uzenet')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Üzenet küldése</button>
    </form>

</x-mainpage>