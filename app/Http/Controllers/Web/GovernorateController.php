<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\GovernorateRequest;
use App\Models\Country;
use App\Models\Governorate;
use App\Services\Web\GovernorateService;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;

class GovernorateController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly GovernorateService $governorateService) {}


    public function index(Request $request)
    {
        $governorates = $this->governorateService->index($request);
        return view('admin.pages.governorateies.index', compact('governorates'));
    }

    public function create()
    {
        $countries = Country::all();
        return view('admin.pages.governorateies.create', compact('countries'));
    }

    public function store(GovernorateRequest $request)
    {
        $data = $request->validated();
        $data['code'] = strtoupper(substr($data['name']['en'], 0, 2)); // أول 2 حروف
        $this->governorateService->store($data);
        return redirect()->route('governorates.index')->with('Add', __('dashboard.Governorate created successfully'));
    }

    public function edit($id)
    {
        $governorate = Governorate::findOrFail($id);
        $countries = Country::all();
        return view('admin.pages.governorateies.update', compact('governorate', 'countries'));
    }

    public function update(GovernorateRequest $request, $id)
    {
        $this->governorateService->update($request->validated(), $id);
        return redirect()->route('governorates.index')->with('edit', __('dashboard.Governorate updated successfully'));
    }

    public function destroy($id)
    {
        $this->governorateService->destroy($id);
        return redirect()->route('governorates.index')->with('delete', __('dashboard.Governorate deleted successfully'));
    }
}
