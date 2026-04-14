<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patron;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class PatronAuthController extends Controller
{
    public function showLogin()
    {
        return view('patron.login');
    }

    public function login(Request $request)
    {
        $patron = Patron::where('email', $request->email)->first();

        if ($patron && Hash::check($request->password, $patron->password)) {

            Session::put('patron_id', $patron->id);
            Session::put('patron_name', $patron->name);

            return redirect()->route('opac.index');
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function logout()
    {
        Session::forget('patron_id');
        Session::forget('patron_name');

        return redirect()->route('patron.login');
    }
}