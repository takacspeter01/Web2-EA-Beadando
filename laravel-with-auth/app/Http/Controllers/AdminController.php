<?php

namespace App\Http\Controllers;

use App\Models\Gep;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function adminPage(Request $request)
    {
        if ($request->user()->role == 1) {
            $gepek = Gep::with(['processzor', 'oprendszer'])->get();

            return view('crud.admin', ['gepek' => $gepek]);
        }

        return redirect('user');
    }
}