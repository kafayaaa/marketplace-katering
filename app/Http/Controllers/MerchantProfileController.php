<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Merchant;

class MerchantProfileController extends Controller
{
    public function merchantProfile() {
        $merchant = Auth::guard('merchant')->user();
        return view('merchant/profile/profile', compact('merchant'));
    }

    public function merchantProfileEdit() {
        $merchant = Auth::guard('merchant')->user();
        return view('merchant/profile/profile-edit', compact('merchant'));
    }

    public function merchantProfileUpdate(Request $request)
    {
        $merchant = Auth::guard('merchant')->user();

        $request->validate([
            'name' => 'max:255',
            'email' => 'email|unique:merchants,email,' . $merchant->id,
            'password' => 'nullable|min:8',
            'address' => 'nullable|max:255',
            'phone' => 'nullable|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/merchants'), $imageName);
            $data['image'] = $imageName;
        }

        $merchant->update($data);

        return redirect()->route('merchantProfile')->with('success', 'Data berhasil diubah');
    }
}
