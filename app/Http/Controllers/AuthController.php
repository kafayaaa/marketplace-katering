<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Merchant
    public function merchantLogin() {
        return view('auth/merchant-login');
    }

    public function merchantRegister() {
        return view('auth/merchant-register');
    }

    public function merchantStore(Request $request) {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:merchants',
            'password' => 'required|min:8',
        ]);

        Merchant::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return to_route('merchantLogin')->with('success', 'Berhasil Daftar Akun Merchant');;
    }

    public function merchantAuthentication(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $merchant = Merchant::where('email', $request->email)->first();

        if ($merchant && Hash::check($request->password, $merchant->password)) {

            Auth::guard('merchant')->login($merchant);

            $request->session()->regenerate();
            return to_route('merchantDashboard');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function merchantLogout(Request $request)
    {
        Auth::guard('merchant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }


    // Customer
    public function customerLogin() {
        return view('auth/customer-login');
    }

    public function customerRegister() {
        return view('auth/customer-register');
    }

    public function customerStore(Request $request) {
        $request->validate([
            'username' => 'required|max:255',
            'email' => 'required|email|unique:customers',
            'password' => 'required|min:8',
        ]);

        Customer::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return to_route('customerLogin')->with('success', 'Berhasil Daftar Akun Customer');;
    }

    public function customerAuthentication(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if ($customer && Hash::check($request->password, $customer->password)) {

            Auth::guard('customer')->login($customer);

            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function customerLogout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

}
