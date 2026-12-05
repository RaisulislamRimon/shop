<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;

class LegalController extends Controller
{
    public function terms()
    {
        return view('legal.terms');
    }

    public function privacy()
    {
        return view('legal.privacy');
    }

    public function returns()
    {
        return view('legal.returns');
    }
}
