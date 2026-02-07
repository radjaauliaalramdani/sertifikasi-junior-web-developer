<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    /**
     * Display the company profile page.
     */
    public function index()
    {
        return view('profile-company');
    }
}
