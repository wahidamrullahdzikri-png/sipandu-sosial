<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;

class BantuanController extends Controller
{
    public function index()
    {
        return view('masyarakat.bantuan.index');
    }
}
