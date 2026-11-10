<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    /** /dashboard envía a cada usuario a su panel. */
    public function dashboard()
    {
        return redirect(auth()->user()->rutaPanel());
    }
}
