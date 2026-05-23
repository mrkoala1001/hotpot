<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MapController extends Controller
{
    public function customerMap()
    {
        return view('maps.customer');
    }

    public function odpMap()
    {
        return view('maps.odp');
    }
}
