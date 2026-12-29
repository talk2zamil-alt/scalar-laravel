<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Service;

// The pages every visitor can see.
class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'services' => Service::inOrder(),
            'previews' => Post::withPreview()->get(),
        ]);
    }

    public function services()
    {
        return view('pages.services', ['services' => Service::inOrder()]);
    }

    public function about()
    {
        return view('pages.about', ['services' => Service::inOrder()]);
    }

    public function work()
    {
        return view('pages.work', ['posts' => Post::published()->get()]);
    }

    public function post(string $slug)
    {
        return view('pages.post', ['post' => Post::published()->where('slug', $slug)->firstOrFail()]);
    }

    // The list of pages for Google.
    public function sitemap()
    {
        return response()
            ->view('sitemap', ['posts' => Post::published()->get()])
            ->header('Content-Type', 'application/xml');
    }
}
