<?php

namespace App\Services\Api;

use App\Models\Country;

class CountryService
{

    public function getCountriesWithGovernorates()
    {
        return Country::with('governorates')->latest()->get();
    }
}
