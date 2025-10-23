<?php
<<<<<<< HEAD
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /* Cara 1 */
        $data['name']             = 'Arief';
        $data['tanggal_lahir']    = "2006-07-05";
        $data['hobbies']          = ["Masak", "Coding", "Gaming", "Yapping", "Loving someone who doesnt love me back"];
        $data['my_age']           = date('Y') - date('Y', strtotime($data['tanggal_lahir'])) . " tahun";
        $data['tgl_harus_wisuda'] = "2028-07-25";

        // menghitung hari menuju wisuda
        $hari_ini                     = strtotime(date('Y-m-d'));
        $hari_wisuda                  = strtotime($data['tgl_harus_wisuda']);
        $selisih                      = ($hari_wisuda - $hari_ini) / 60 / 60 / 24; // ubah detik jdi hari
        $data['time_to_study_left']   = $selisih;
        $data['current_semester'] = "3";

        // pesan jika semester <3
        if ($data['current_semester'] <= 3) {
            $data['semester_message'] = "Masih Awal, Kejar TAK";
        } else {
            $data['semester_message'] = "Jangan main-main, kurang-kurangi main game!";
        }
        $data['future_goal'] = "Masuk surga";


        return view('home', $data);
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
=======

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    public function index()
    {

>>>>>>> d52c8a6 (commit modul tempaltes)
    }
}
