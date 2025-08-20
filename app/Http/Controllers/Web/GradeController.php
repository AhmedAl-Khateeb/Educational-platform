<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\GradeRequest;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{

    public function index()
    {
        $grades = Grade::query()->latest()->paginate(10);
        return view('admin.pages.grades.index', compact('grades'));
    }

    public function create()
    {
        return view('admin.pages.grades.create');
    }

    public function store(GradeRequest $request)
    {
        $grade = Grade::create($request->validated());
        return redirect()->route('grade.index')->with('Add', 'Grade created successfully');
    }

    public function edit(string $id)
    {
        $grade = Grade::findOrFail($id);
        return view('admin.pages.grades.update', compact('grade'));
    }

    public function update(GradeRequest $request, string $id)
    {
        $grade = Grade::findOrFail($id);
        $grade->update($request->validated());
        return redirect()->route('grade.index')->with('edit', 'Grade updated successfully');
    }

    public function destroy(string $id)
    {
        $grade = Grade::findOrFail($id);
        $grade->delete();
        return redirect()->route('grade.index')->with('delete', 'Grade deleted successfully');
    }
}
