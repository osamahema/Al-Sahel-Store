<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $productsCount = Product::where('user_id', Auth::id())->count();

        $categoriesCount = Category::count();

        return view('admin.dashboard', compact(
            'productsCount',
            'categoriesCount'
        ));
    }
}