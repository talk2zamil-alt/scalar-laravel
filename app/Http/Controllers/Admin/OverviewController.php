<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Price;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;

// The first page of the dashboard. Every number on it comes from the database.
class OverviewController extends Controller
{
    public function __invoke()
    {
        $services = Service::inOrder();

        return view('admin.overview', [
            'services' => $services,
            'compared' => $services->first(fn ($service) => $service->prices->count() > 1),
            'posts' => Post::orderByDesc('date')->orderBy('title')->get(),
            'priceCount' => Price::count(),
            'changedAt' => Cache::get('website-changed'),
        ]);
    }
}
