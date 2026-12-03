<?php

namespace App\Http\Controllers;

class OfferteController extends Controller
{
    public function create()
    {
        $categories = config('aanbouwdelen');

        return view('configuratie', compact('categories'));
    }
}