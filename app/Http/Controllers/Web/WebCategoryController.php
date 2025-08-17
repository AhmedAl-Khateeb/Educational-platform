<?php

namespace App\Http\Controllers\Web;

use App\Http\Requests\Web\ParentCategoryRequest;
use App\Models\Category;
use App\Services\Web\AdminParentCategoryService;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class WebCategoryController extends Controller
{
   use HttpResponse;

   public function __construct(private readonly AdminParentCategoryService $adminParentCategoryService) {}

   public function index(Request $request)
   {
      $categories = $this->adminParentCategoryService->index($request);
      return view('admin.pages.categories.index', compact('categories'));
   }

   public function create()
   {
      return view('admin.pages.categories.create');
   }

   public function store(ParentCategoryRequest $request)
   {
      $this->adminParentCategoryService->store($request->validated());
      return redirect()->route('categories.index')
         ->with('Add', __('dashboard.Category created successfully'));
   }

   public function edit($id)
   {
      $category = Category::findOrFail($id);
      return view('admin.pages.categories.update', compact('category'));
   }

   public function update(ParentCategoryRequest $request, $id)
   {
      $this->adminParentCategoryService->update($request->validated(), $id);

      return redirect()->route('categories.index')
         ->with('edit', __('dashboard.Category Updated Successfully'));
   }

   public function destroy($id)
   {
      $category = Category::findOrFail($id);
      if (!$category) {
         return redirect()->route('categories.index')->with('Error', 'category not found.');
      }
      $category->delete();

      return redirect()->route('categories.index')
         ->with('delete', __('dashboard.Category Deleted Successfully'));
   }
}
