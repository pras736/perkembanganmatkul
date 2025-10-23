<?php
<<<<<<< HEAD
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class HomeController extends Controller
{
    public function signup(Request $request)
    {
        //dd($request->all());
        $pageData['name'] = $request->name;
        $pageData['email'] = $request->email;
        $pageData['password'] = $request->password;
        $request->validate([
            'name' => 'required|max:10',
            'email' => ['required', 'email'],
            'password' => [
                'required',           // Wajib diisi
                'string',             // Harus berupa string
                'min:8',              // Minimal 8 karakter
                'regex:/[a-z]/',      // Harus mengandung setidaknya 1 huruf kecil
                'regex:/[A-Z]/',      // Harus mengandung setidaknya 1 huruf besar
                'regex:/[0-9]/',      // Harus mengandung setidaknya 1 angka
            ],
        ]);
        return view('signup-success', $pageData);
    }
    public function index()
    {
        $pageData['username'] = 'Heroku';
        $pageData['last_login'] = date('Y-m-d H:i:s');
        $pageData['list_pendidikan'] = ['SD', 'SMP', 'SMA', 'S1', 'S2', 'S3'];
        return view('simple-home', $pageData);
    }

    public function redirectTo($tujuan)
    {
        $tujuan = strtolower($tujuan);
        if ($tujuan === 'login') {
            return redirect()->route('auth');
        } elseif ($tujuan === 'belanja') {
            return redirect()->away('https://www.tokopedia.com');
        } else {
            return redirect()->route('home')->with('info', 'Selamat Datang.');
        }
    }
=======

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;


class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $name = "Prasetio";
        $birthdate = Carbon::create(2006, 3, 7);
        $hobbies = ["Main valorant"];
        $tgl_harus_wisuda = Carbon::create(2024, 10, 15);
        $current_semester = 3;
        $future_goal = "Pengen kerja di Freeport";


        $my_age = $birthdate->age;


        $time_to_study_left = Carbon::now()->diffInDays($tgl_harus_wisuda, false);


        if ($current_semester <=3) {
            $semester_message = "Masih Awal, Kejar TAK";
        } else {
            $semester_message = "Jangan main-main, kurang-kurangi main game!";
        }

        // Return data
        return view('home', [
            "name"              => $name,
            "my_age"            => $my_age,
            "hobbies"           => $hobbies,
            "tgl_harus_wisuda"  => $tgl_harus_wisuda->toDateString(),
            "time_to_study_left"=> $time_to_study_left . " hari lagi",
            "current_semester"  => $current_semester,
            "semester_message"  => $semester_message,
            "future_goal"       => $future_goal
        ]);
    }

>>>>>>> d52c8a6 (commit modul tempaltes)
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

<<<<<<< HEAD
=======
    public function redirectTo(){
        
    }

>>>>>>> d52c8a6 (commit modul tempaltes)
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
<<<<<<< HEAD
=======
      public function signup(Request $request){
      //dd($request->all());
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

      $pageData['name']     = $request->name;
      $pageData['email']    = $request->email;
      $pageData['password'] = $request->password;
      return view('signup-success', $pageData);
  }
>>>>>>> d52c8a6 (commit modul tempaltes)
}
