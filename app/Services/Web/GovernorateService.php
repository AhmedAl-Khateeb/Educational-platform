<?php

namespace App\Services\Web;

use App\Models\Governorate;
use Illuminate\Http\Request;

class GovernorateService
{
    public function index(Request $request)
    {
        $query = Governorate::latest();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name->ar', 'like', "%{$search}%")
                ->orWhere('name->en', 'like', "%{$search}%");
        }
        return $query->paginate(10);
    }

    public function store(array $data)
    {
        return Governorate::create($data);
    }

    public function update(array $data, $id)
    {
        return Governorate::findOrFail($id)->update($data);
    }

    public function destroy($id)
    {
        return Governorate::find($id)->delete();
    }
}
