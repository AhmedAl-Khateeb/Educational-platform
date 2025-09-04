<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ViewRequest;
use App\Models\View;

class ViewController extends Controller
{

    public function index()
    {
        $views = View::query()->latest()->paginate(10);
        return view('admin.pages.views.index', compact('views'));
    }


    public function edit($id)
    {
        $view = View::findOrFail($id);
        return view('admin.pages.views.update', compact('view'));
    }


    public function update(ViewRequest $request, string $id)
    {
        $view = View::findOrFail($id);
        $view->update($request->validated());
        return redirect()->route('view.index')->with('edit', __('dashboard.View Updated Successfully'));
    }


    public function destroy(string $id)
    {
        $view = View::findOrFail($id);
        $view->delete();
        return redirect()->route('view.index')->with('delete', __('dashboard.View Deleted Successfully'));
    }
}
