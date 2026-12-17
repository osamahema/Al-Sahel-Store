<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->latest()->paginate(5);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191',
        ], [
            'name.required' => 'اسم الصنف مطلوب',
        ]);

        $category = new Category;
        $category->name = $request->name;
        $category->save();

        return redirect()->route('admin.categories.index')
            ->with('success', 'تمت إضافة الصنف بنجاح');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:191',
        ], [
            'name.required' => 'اسم الصنف مطلوب',
        ]);

        $category->name = $request->name;
        $category->save();

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم تعديل الصنف بنجاح');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'لا يمكن حذف صنف يحتوي على منتجات');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم حذف الصنف بنجاح');
    }
}
