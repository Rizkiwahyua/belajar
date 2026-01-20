<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HaloController extends Controller
{
    public function index()
{
    $pesan = "Halo dari Controller ke View 🚀";
    return view('halo', compact('pesan'));
}

}
