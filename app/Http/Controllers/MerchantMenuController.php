<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MerchantMenuController extends Controller
{
    public function merchantMenu()
    {
        $menus = Menu::all();
        return view('merchant/menu/menu', compact('menus'));
    }

    public function merchantMenuCreate()
    {
        return view('merchant/menu/menu-create');
    }

    public function merchantMenuStore(Request $request)
    {
        $merchant = auth()->guard('merchant')->user();

        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $data = $request->all();
        $data['merchant_id'] = $merchant->id;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/menus'), $imageName);
            $data['image'] = $imageName;
        }

        Menu::create($data);

        return redirect()->route('merchantMenu')->with('success', 'Menu berhasil dibuat!');
    }

    public function merchantMenuEdit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('merchant/menu/menu-edit', compact('menu'));
    }

    public function merchantMenuUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $menu = Menu::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/menus'), $imageName);
            $data['image'] = $imageName;
        }

        $menu->update($data);

        return redirect()->route('merchantMenu')->with('success', 'Menu berhasil diperbarui!');
    }

    public function merchantMenuDelete($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return redirect()->route('merchantMenu')->with('success', 'Menu berhasil dihapus!');
    }
}
