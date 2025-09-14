<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\PackageRequest;
use App\Models\Grade;
use App\Models\Package;
use App\Models\Section;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::latest()->paginate(10);
        return view('admin.pages.packages.index', compact('packages'));
    }

    public function create()
    {
        $grades = Grade::all();
        $sections = Section::all();
        return view('admin.pages.packages.create', compact('sections', 'grades'));
    }

    public function store(PackageRequest $request)
    {
        Package::create($request->validated());
        return redirect()->route('package.index')->with('Add', 'Package created successfully');
    }

    public function edit($id)
    {
        $grades = Grade::all();
        $sections = Section::all();
        $package = Package::find($id);
        return view('admin.pages.packages.update', compact('package', 'sections', 'grades'));
    }

    public function update(PackageRequest $request, $id)
    {
        $package = Package::find($id);
        $package->update($request->validated());
        return redirect()->route('package.index')->with('edit', 'Package updated successfully');
    }

    public function destroy($id)
    {
        $package = Package::find($id);
        $package->delete();
        return redirect()->route('package.index')->with('delete', 'Package deleted successfully');
    }
}
