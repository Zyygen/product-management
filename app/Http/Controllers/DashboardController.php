<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Đếm tổng số sản phẩm
        $totalProducts = Product::count();

        // 2. Đếm tổng số danh mục
        $totalCategories = Category::count();

        // 3. Lấy 5 sản phẩm mới nhất (có Eager Loading category để hiển thị tên danh mục)
        $latestProducts = Product::with('category')->latest()->take(5)->get();

        return view('dashboard', compact('totalProducts', 'totalCategories', 'latestProducts'));
    }
}