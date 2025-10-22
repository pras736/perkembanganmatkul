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
        return view('login-form');
    }

    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if (strlen($password) < 3 || !preg_match('/[A-Z]/', $password)) {
            return view('login-form', [
                'info' => 'error',
                'message' => 'Password harus minimal 3 karakter dan mengandung huruf kapital!'
            ]);
        }

        $nim = 'Arief123';

        if ($username === $nim && $password === $nim) {
            return view('login-form', [
                'info' => 'success',
                'message' => 'Login berhasil! Selamat datang'
            ]);
        } else {
            return view('login-form', [
                'info' => 'error',
                'message' => 'Username atau Password salah!'
            ]);
        }
    }
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
