<?php

namespace App\Services\Web;

use App\Models\Country;

class CountryService
{
    public function index()
    {
        return Country::query()->latest()->paginate(10);
    }

    public function store(array $data)
    {
        Country::query()->create($data);
    }

    public function update(array $data, string $id)
    {
        Country::query()->findOrFail($id)->update($data);
    }

    public function destroy($id)
    {
        Country::query()->findOrFail($id)->delete();
    }
}
