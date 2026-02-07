<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('created_at', 'desc')->take(5)->get();
        $galleries = Gallery::orderBy('created_at', 'desc')->take(8)->get();
        
        return view('home', compact('services', 'galleries'));
    }
}

