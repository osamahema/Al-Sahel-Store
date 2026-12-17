@extends('layouts.admin')

@section('title', 'المنتجات')

@section('page-heading', 'إدارة المنتجات')

@section('content')
<div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between mb-4">
        <h4>قائمة المنتجات</h4>
        <a href="{{ route('admin.products.create') }}" class="btn btn-main">إضافة منتج</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>اسم المنتج</th>
                    <th>الصنف</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? 'غير محدد' }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>{{ number_format($product->price, 2) }}</td>

                    <td>
                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="btn btn-warning btn-sm">تعديل</a>

                        <form action="{{ route('admin.products.destroy', $product) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('هل تريد الحذف؟')">
                                حذف
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">لا توجد منتجات حتى الآن</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $products->links() }}
</div>
@endsection