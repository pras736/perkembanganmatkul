<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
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
public function edit(string $param1 = null)
{
    if ($param1 === null) {
        return "Masukkan Jabatan anda!";
    } elseif (strtolower($param1) === 'kepala-sekolah') {
        return "Anda mengakses sebagai Kepala Sekolah";
    } elseif (strtolower($param1) === 'guru-biasa') {
        return "Anda mengakses sebagai Guru Biasa";
    }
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
