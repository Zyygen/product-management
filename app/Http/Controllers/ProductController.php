<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Hiển thị danh sách (Giải quyết yêu cầu 2.1.b, 3.1, 3.2, 3.4)
    public function index(Request $request)
    {
        // Sử dụng with() để tránh lỗi N+1 query
        $query = Product::with('category'); 

        // Tính năng: Tìm kiếm theo tên
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Tính năng: Sắp xếp theo giá
        if ($request->has('sort')) {
            $sortOrder = $request->sort == 'desc' ? 'desc' : 'asc';
            $query->orderBy('price', $sortOrder);
        } else {
            $query->latest(); // Mặc định hiển thị mới nhất
        }

        // Phân trang
        $products = $query->paginate(10);

        return view('products.index', compact('products'));
    }

    // Hiển thị form thêm mới
    public function create()
    {
        // Lấy danh sách danh mục để đổ vào thẻ <select>
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // Xử lý lưu dữ liệu thêm mới (Giải quyết yêu cầu 2.1.a, 3.3)
    public function store(Request $request)
    {
        // 1. Validate dữ liệu đầu vào
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // 2. Xử lý upload ảnh
        if ($request->hasFile('image')) {
            // Lưu ảnh vào thư mục storage/app/public/products
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        // 3. Lưu vào database
        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    // Hiển thị form cập nhật
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // Xử lý lưu dữ liệu cập nhật
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Xử lý nếu người dùng upload ảnh mới
        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu có
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Lưu ảnh mới
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // Xóa sản phẩm
    public function destroy(Product $product)
    {
        // Xóa ảnh trong thư mục storage (nếu có) trước khi xóa data
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Xóa sản phẩm thành công!');
    }
}