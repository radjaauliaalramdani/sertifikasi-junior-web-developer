<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleryItems = Gallery::latest()->get();
        
        return view('gallery', compact('galleryItems'));
    }
}
