<?php

namespace App\Http\Controllers;

use App\Models\Uzenet;
use Illuminate\Http\Request;

class UzenetController extends Controller
{
    public function create()
    {
        return view('kapcsolat');
    }

    public function store(Request $request)
    {
        $rules = [
            'nev' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'targy' => ['required', 'string', 'min:2', 'max:200'],
            'uzenet' => ['required', 'string', 'min:5', 'max:3000'],
        ];

        $messages = [
            'required' => 'A(z) :attribute mező kitöltése kötelező.',
            'email' => 'Érvényes e-mail címet adj meg.',
            'min' => 'A(z) :attribute mező legalább :min karakter hosszú legyen.',
            'max' => 'A(z) :attribute mező legfeljebb :max karakter lehet.',
            'string' => 'A(z) :attribute mezőnek szövegnek kell lennie.',
        ];

        $validated = $request->validate($rules, $messages);

        Uzenet::create($validated);

        return redirect()
            ->route('kapcsolat.create')
            ->with('success', 'Az üzeneted sikeresen elküldtük és elmentettük.');
    }

    public function index()
    {
        $uzenetek = Uzenet::latest()->get();

        return view('uzenetek', [
            'uzenetek' => $uzenetek,
        ]);
    }
}