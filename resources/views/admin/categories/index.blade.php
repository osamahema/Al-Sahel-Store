@extends('layouts.admin')

@section('title', 'الأصناف')

@section('page-heading', 'إدارة الأصناف')

@section('content')
<div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between mb-4">
        <h4>قائمة الأصناف</h4>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-main">إضافة صنف</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>رقم</th>
                    <th>اسم الصنف</th>
                    <th>عدد المنتجات</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->products_count }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning btn-sm">تعديل</a>

                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('هل تريد الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">لا توجد أصناف حتى الآن</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- أزرار التنقل بين الصفحات --}}
    {{ $categories->links() }}
</div>
@endsection
