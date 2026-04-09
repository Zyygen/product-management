@extends('layout.master')

@section('title', 'Sửa Sản phẩm')

@section('content')
<h2>Sửa Sản phẩm: {{ $product->name }}</h2>
<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="mt-4">
    @csrf
    @method('PUT') <div class="mb-3">
        <label>Tên sản phẩm</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
    </div>
    <div class="mb-3">
        <label>Danh mục</label>
        <select name="category_id" class="form-select" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Giá (VNĐ)</label>
            <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Số lượng</label>
            <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity) }}" required>
        </div>
    </div>
    <div class="mb-3">
        <label>Hình ảnh hiện tại</label><br>
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" width="150" class="mb-2">
        @else
            <p class="text-muted">Chưa có ảnh</p>
        @endif
        <input type="file" name="image" class="form-control" accept="image/*">
        <small class="text-muted">Chọn ảnh mới nếu muốn thay đổi.</small>
    </div>
    <button type="submit" class="btn btn-primary">Cập nhật</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
</form>
@endsection