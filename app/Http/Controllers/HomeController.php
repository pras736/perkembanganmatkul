<?php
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
    }
}
