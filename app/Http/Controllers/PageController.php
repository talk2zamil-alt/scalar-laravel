<?php

namespace App\Http\Controllers;

use App\Models\Service;

// The pages every visitor can see.
class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', ['services' => Service::inOrder()]);
    }

    public function services()
    {
        return view('pages.services', ['services' => Service::inOrder()]);
    }

    public function about()
    {
        return view('pages.about', ['services' => Service::inOrder()]);
    }
}
