<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
<<<<<<< HEAD
        //
=======
    return "Data matakuliah BPF 2 TIC";
>>>>>>> d52c8a6 (commit modul tempaltes)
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
<<<<<<< HEAD
    public function show(string $id)
    {
        //
    }

=======
    public function show(string $param1 = null)
    {
        if ($param1 === null) {
            return "Masukkan kode matakuliah!";
        } else {
            return "Anda mengakses matakuliah " . strtoupper($param1);
        }
    }


>>>>>>> d52c8a6 (commit modul tempaltes)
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
