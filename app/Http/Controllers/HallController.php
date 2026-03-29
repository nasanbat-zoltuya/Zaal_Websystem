<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HallController extends Controller
{
    // HOME
    public function home()
    {
        return view('home');
    }

    // SCHEDULE
    public function schedule()
    {
        // mock data
        $halls = ['Hall A', 'Hall B', 'Hall C'];
        $times = ['08:00', '09:00', '10:00', '11:00'];

        return view('schedule', compact('halls', 'times'));
    }

    // BOOK PAGE
    public function book()
    {
        $halls = ['Hall A', 'Hall B', 'Hall C'];
        return view('booking', compact('halls'));
    }

    // SAVE BOOKING
    public function store(Request $request)
    {
        // Одоохондоо fake save
        return redirect('/schedule')->with('success', 'Booking амжилттай!');
    }

    // LOGIN PAGE
    public function login()
    {
        return view('auth.login');
    }

    // REGISTER PAGE
    public function register()
    {
        return view('auth.register');
    }

    // ADMIN
    public function admin()
    {
        return view('admin.dashboard');
    }
}