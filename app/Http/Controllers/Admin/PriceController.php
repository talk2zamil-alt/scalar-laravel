<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Price;
use App\Models\Service;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    public function create(Service $service)
    {
        $price = new Price(['is_from' => true, 'position' => $service->prices()->max('position') + 1]);

        return view('admin.prices.form', ['service' => $service, 'price' => $price]);
    }

    public function store(Request $request, Service $service)
    {
        $price = $service->prices()->create($this->check($request));

        return redirect('/admin/services')->with('saved', "$price->name is on the website.");
    }

    public function edit(Price $price)
    {
        return view('admin.prices.form', ['service' => $price->service, 'price' => $price]);
    }

    public function update(Request $request, Price $price)
    {
        $price->update($this->check($request));

        return redirect('/admin/services')->with('saved', "$price->name costs ".lcfirst($price->label()).'.');
    }

    public function destroy(Price $price)
    {
        $price->delete();

        return redirect('/admin/services')->with('saved', "$price->name is deleted.");
    }

    private function check(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'integer', 'between:1,100000000'],
            'is_from' => ['required', 'boolean'],
            'text' => ['required', 'string', 'max:400'],
            'position' => ['required', 'integer', 'between:0,999'],
        ], [
            'amount.integer' => 'Use numbers only, without commas or the ₦ sign.',
        ]);
    }
}
