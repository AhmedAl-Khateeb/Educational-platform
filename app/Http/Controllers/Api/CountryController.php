<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\CountryResource;
use App\Services\Api\CountryService;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly CountryService $countryService) {}

    public function index()
    {
        $countries = $this->countryService->getCountriesWithGovernorates();
        return $this->resourceResponse(CountryResource::collection($countries));
    }
}
