<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $totalImages = \App\Models\Image::count();
        $userImages = auth()->user()->images()->count();
        $totalUsers = \App\Models\User::whereHas('role', function($query) {
            $query->where('slug', '!=', 'master');
        })->count();
        $storageUsed = \App\Models\Image::sum('size');

        return view('home', compact('totalImages', 'userImages', 'totalUsers', 'storageUsed'));
    }
}
