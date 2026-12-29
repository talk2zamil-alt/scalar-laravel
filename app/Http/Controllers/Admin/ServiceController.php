<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return view('admin.services.index', ['services' => Service::inOrder()]);
    }

    public function create()
    {
        $service = new Service(['position' => Service::max('position') + 1]);

        return view('admin.services.form', ['service' => $service]);
    }

    public function store(Request $request)
    {
        $service = Service::create($this->check($request));

        return redirect('/admin/services')->with('saved', "$service->title is on the website.");
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', ['service' => $service]);
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->check($request));

        return redirect('/admin/services')->with('saved', "$service->title is saved.");
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect('/admin/services')->with('saved', "$service->title is deleted.");
    }

    // The rules for the form. Nothing is saved when one of them fails.
    private function check(Request $request): array
    {
        $details = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'text' => ['required', 'string', 'max:600'],
            'points' => ['required', 'string', 'max:1000'],
            'message' => ['required', 'string', 'max:200'],
            'note' => ['nullable', 'string', 'max:600'],
            'proof_text' => ['nullable', 'required_with:proof_link', 'string', 'max:80'],
            'proof_link' => ['nullable', 'required_with:proof_text', 'string', 'max:200', 'regex:#^(/|https?://)#'],
            'position' => ['required', 'integer', 'between:0,999'],
            'extra' => ['required', 'boolean'],
        ], [
            'proof_link.regex' => 'Start the address with / or https://',
        ]);

        // Each line of the box becomes one point. Empty lines are left out.
        $lines = array_map('trim', explode("\n", $details['points']));
        $details['points'] = array_values(array_filter($lines, fn ($line) => $line !== ''));

        return $details;
    }
}
