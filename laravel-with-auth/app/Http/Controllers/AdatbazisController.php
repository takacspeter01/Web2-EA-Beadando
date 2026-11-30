<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Gep;
use App\Models\Oprendszer;
use App\Models\Processzor;
use Illuminate\Http\Request;

class AdatbazisController extends Controller
{
    public function index()
    {
        $gepek = Gep::with(['processzor', 'oprendszer'])->get();

        return view('adatbazis', ['gepek' => $gepek]);
    }

    public function admin()
    {
        $gepek = Gep::with(['processzor', 'oprendszer'])->get();

        return view('crud.admin', ['gepek' => $gepek]);
    }

    //crud
    public function create()
    {
        return view('crud.create', [
            'processzor' => Processzor::all(),
            'oprendszer' => Oprendszer::all(),
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
        'gyarto' => ['required', 'string', 'not_regex:/^\d+$/', 'max:255'],
        'tipus' => ['required', 'string', 'not_regex:/^\d+$/', 'max:255'],
        'kijelzo' => ['required', 'integer', 'min:0'],
        'memoria' => ['required', 'integer', 'min:0'],
        'merevlemez' => ['required', 'integer', 'min:0'],
        'videovezerlo' => ['required', 'string', 'not_regex:/^\d+$/', 'max:255'],
        'processzorid' => ['required', 'exists:processzor,id'],
        'oprendszerid' => ['exists:oprendszer,id'],
        'ar' => ['required', 'numeric', 'min:0'],
        'db' => ['required', 'integer', 'min:0'],
        ];

        $messages = [
        'integer' => 'A(z) :attribute mezőnek egész számnak kell lennie.',
        'numeric' => 'A(z) :attribute mezőnek számnak kell lennie.',
        'string' => 'A(z) :attribute mezőnek szövegnek kell lennie.',
        'not_regex' => 'A(z) :attribute mező nem állhat kizárólag számokból.',
        'required' => 'A(z) :attribute mező kitöltése kötelező.',
        'min' => 'A(z) :attribute értéke nem lehet kisebb, mint :min.',
        'exists' => 'A kiválasztott :attribute érvénytelen.',
        ];
        $validated = $request->validate($rules, $messages);

        Gep::create($validated);

        return redirect()->route('crud.admin')->with('success', 'Új notebook sikeresen hozzáadva.');
    }

    public function edit(Gep $gep)
    {
        return view('crud.update', [
            'gep' => $gep,
            'processzor' => Processzor::all(),
            'oprendszer' => Oprendszer::all(),
        ]);
    }

    public function update(Request $request, Gep $gep)
    {
        $rules = [
        'gyarto' => ['required', 'string', 'not_regex:/^\d+$/', 'max:255'],
        'tipus' => ['required', 'string', 'not_regex:/^\d+$/', 'max:255'],
        'kijelzo' => ['required', 'integer', 'min:0'],
        'memoria' => ['required', 'integer', 'min:0'],
        'merevlemez' => ['required', 'integer', 'min:0'],
        'videovezerlo' => ['required', 'string', 'not_regex:/^\d+$/', 'max:255'],
        'processzorid' => ['required', 'exists:processzor,id'],
        'oprendszerid' => ['exists:oprendszer,id'],
        'ar' => ['required', 'numeric', 'min:0'],
        'db' => ['required', 'integer', 'min:0'],
        ];

        $messages = [
        'integer' => 'A(z) :attribute mezőnek egész számnak kell lennie.',
        'numeric' => 'A(z) :attribute mezőnek számnak kell lennie.',
        'string' => 'A(z) :attribute mezőnek szövegnek kell lennie.',
        'not_regex' => 'A(z) :attribute mező nem állhat kizárólag számokból.',
        'required' => 'A(z) :attribute mező kitöltése kötelező.',
        'min' => 'A(z) :attribute értéke nem lehet kisebb, mint :min.',
        'exists' => 'A kiválasztott :attribute érvénytelen.',
        ];

        $validated = $request->validate($rules, $messages);

        $gep->update($validated);

        return redirect()->route('crud.admin')->with('success', 'Notebook sikeresen frissítve.');
    }

    public function destroy(Gep $gep)
    {
        $gep->delete();

        return redirect()->route('crud.admin')->with('success', 'Notebook törölve.');
    }

    //chart
    public function diagram()
{
    $gepek = Gep::with(['processzor', 'oprendszer'])->get();

    // 1. Gyártónkénti összesítés (készlet / db és gépek száma)
    $gyartoCsoport = $gepek->groupBy('gyarto');
    $gyartoNevek = $gyartoCsoport->keys()->values();
    $gyartoKeszlDb = $gyartoCsoport->map(fn ($items) => (int) $items->sum('db'))->values();
    $gyartoAtlagAr = $gyartoCsoport->map(fn ($items) => (int) round($items->avg('ar')))->values();

    // 2. Operációs rendszer szerinti megoszlás
    $opCsoport = $gepek->groupBy(fn ($item) => optional($item->oprendszer)->nev ?? 'Nincs megadva');
    $opNevek = $opCsoport->keys()->values();
    $opDb = $opCsoport->map(fn ($items) => $items->count())->values();

    return view('diagram', [
        'gyartoNevek' => $gyartoNevek,
        'gyartoKeszlDb' => $gyartoKeszlDb,
        'gyartoAtlagAr' => $gyartoAtlagAr,
        'opNevek' => $opNevek,
        'opDb' => $opDb,
    ]);
}


    
}