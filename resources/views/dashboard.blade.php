@extends('layout.master')

@section('title', 'Dashboard')

@section('content')
    <h2 class="mb-4">Tổng quan hệ thống</h2>

    <div class="row mb-5">
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tổng số Danh mục</h5>
                    <p class="card-text display-4">{{ $totalCategories }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-success mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tổng số Sản phẩm</h5>
                    <p class="card-text display-4">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>
    </div>

    <h4 class="mb-3">5 Sản phẩm mới nhất</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Ngày thêm</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestProducts as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" width="50" alt="Ảnh">
                            @else
                                <span class="text-muted">Không có ảnh</span>
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td><strong class="text-danger">{{ number_format($product->price) }} VNĐ</strong></td>
                        <td>{{ $product->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Chưa có sản phẩm nào trong hệ thống.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </table>
    </div>
@endsection