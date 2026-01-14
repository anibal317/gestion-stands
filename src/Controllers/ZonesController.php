<?php

namespace Vendor\GestionStands\Controllers;

use Illuminate\Routing\Controller;

class ZonesController extends Controller
{
    public function index()
    {
        return view('gestion-stands::zones');
    }
}