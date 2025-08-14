<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\CountryRequest;
use App\Models\Country;
use App\Services\Web\CountryService;

class CountryController extends Controller
{
    public function __construct(private readonly CountryService $countryService) {}


    public function index()
    {
        $countries = $this->countryService->index();
        return view('admin.pages.countries.index', compact('countries'));
    }

    public function create()
    {
        return view('admin.pages.countries.create');
    }

    public function store(CountryRequest $request)
    {
        $data = $request->validated();
        $data['code'] = strtoupper(substr($data['name']['en'], 0, 2)); // أول 2 حروف
        $this->countryService->store($data);

        return redirect()->route('countries.index')->with('Add', 'Country created successfully');
    }

    public function edit($id)
    {
        $country = Country::findOrFail($id);
        return view('admin.pages.countries.update', compact('country'));
    }

    public function update(CountryRequest $request, $id)
    {
        $this->countryService->update($request->validated(), $id);
        return redirect()->route('countries.index')->with('edit', 'Country updated successfully');
    }

    public function destroy($id)
    {
        $this->countryService->destroy($id);
        return redirect()->route('countries.index')->with('delete', 'Country deleted successfully');
    }
}
