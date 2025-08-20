<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\SectionRequest;
use App\Models\Grade;
use App\Models\Section;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::latest()->paginate(10);
        return view('admin.pages.sections.index', compact('sections'));
    }

    public function create()
    {
        $grades = Grade::all();
        return view('admin.pages.sections.create', compact('grades'));
    }

    public function store(SectionRequest $request)
    {
        Section::create($request->validated());
        return redirect()->route('section.index')->with('Add', 'Section created successfully');
    }


    public function edit(string $id)
    {
        $grades = Grade::all();
        $section = Section::findOrFail($id);
        return view('admin.pages.sections.update', compact('section', 'grades'));
    }

    public function update(SectionRequest $request, string $id)
    {
        Section::findOrFail($id)->update($request->validated());
        return redirect()->route('section.index')->with('edit', 'Section updated successfully');
    }

    public function destroy(string $id)
    {
        $section = Section::findOrFail($id);
        $section->delete();
        return redirect()->route('section.index')->with('delete', 'Section deleted successfully');
    }
}
