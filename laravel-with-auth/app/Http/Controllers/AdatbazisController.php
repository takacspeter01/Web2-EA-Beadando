<?php

namespace App\Http\Controllers;

use App\Models\Gep;

class AdatbazisController extends Controller
{
    public function index()
    {
        $gepek = Gep::with(['processzor', 'oprendszer'])->get();

        return view('adatbazis', ['gepek' => $gepek]);
    }
}
