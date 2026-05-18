<?php
namespace App\Http\Controllers;

use App\Models\MenuItem;

class KasirController extends Controller
{
    public function index()
    {
        $menus = MenuItem::where('is_active', true)->get();
        return view('kasir.index', compact('menus'));
    }
}