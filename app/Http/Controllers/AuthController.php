<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view ('login-form');

    }

    /**
     * Show the form for creating a new resource.
     */
    public function login(Request $request)
    {
      $request->validate([
		    'name'  => 'required|max:10',
		    'email' => ['required','email'],
		    'password' => [
		        'required',           // Wajib diisi
		        'string',             // Harus berupa string
		        'min:8',              // Minimal 8 karakter
		        'regex:/[a-z]/',      // Harus mengandung setidaknya 1 huruf kecil
		        'regex:/[A-Z]/',      // Harus mengandung setidaknya 1 huruf besar
		        'regex:/[0-9]/',      // Harus mengandung setidaknya 1 angka
		    ],
		]);
      //dd($request->all());

      $pageData['name']     = $request->name;
      $pageData['email']    = $request->email;
      $pageData['password'] = $request->password;
      return view('signup-success', $pageData);
    }
}
