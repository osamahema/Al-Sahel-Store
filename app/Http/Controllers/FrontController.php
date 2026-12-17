<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $request->validate([
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $selectedCategory = $request->category_id;

        $query = Product::with('category')->latest();

        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory);
        }

        $products = $query->paginate(6);

        return view('home.index', compact(
            'products',
            'categories',
            'selectedCategory'
        ));
    }

    public function categories()
    {
        $categories = Category::all();

        return view('home.categories', compact('categories'));
    }

    public function category(Category $category)
    {
        $products = Product::where('category_id', $category->id)
            ->latest()
            ->paginate(6);

        return view('home.category', compact('category', 'products'));
    }

    public function show(Product $product)
    {
        return view('home.show', compact('product'));
    }
}