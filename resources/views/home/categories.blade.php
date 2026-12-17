@extends('layouts.site')

@section('title', 'أصناف المتجر | متجر الساحل')

@section('content')

<section class="page-banner">
    <div class="container">
        <h1>المنتجات | Products</h1>
        <p>اختر الصنف الذي تريد استكشافه.</p>
    </div>
</section>

<section class="section section-light" id="categories">
    <div class="container">

        <div class="section-heading">
            <small>CHOOSE YOUR CATEGORY</small>
            <h2>أصناف متجر الساحل</h2>
            <p>كل صنف يحتوي على المنتجات التابعة له.</p>
        </div>

        <div class="row g-4">

            @forelse($categories as $category)
                <div class="col-md-6 col-lg-4">

                    <a href="{{ route('products.category', $category->id) }}"
                       class="category-card">

                        <div class="category-icon">🛍</div>

                        <h3>{{ $category->name }}</h3>

                        <p>استعرض جميع المنتجات في هذا الصنف.</p>

                        <span class="category-count">
                            {{ $category->products->count() }} منتج
                        </span>

                    </a>

                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        لا توجد أصناف حالياً. أضف الأصناف من لوحة التحكم.
                    </div>
                </div>
            @endforelse

        </div>
    </div>
</section>

@endsection
