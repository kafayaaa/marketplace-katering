<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class LandingPageController extends Controller
{
    public function index()
    {
        $menus = Menu::all();
        return view('welcome', compact('menus'));
    }

    public function menuDetail($id)
    {
        $menu = Menu::find($id);
        return view('menu-detail', compact('menu'));
    }
}
