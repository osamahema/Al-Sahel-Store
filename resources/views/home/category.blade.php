@extends('layouts.site')

@section('title', $category->name . ' | متجر الساحل')

@section('content')

<section class="page-banner">
    <div class="container">
        <h1>{{ $category->name }}</h1>
        <p>استكشف المنتجات المتوفرة في صنف {{ $category->name }}.</p>
    </div>
</section>

<section class="section section-light">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="fw-bold">{{ $category->name }}</h2>
                <p class="text-secondary">المنتجات التابعة لهذا الصنف فقط.</p>
            </div>

            <a href="{{ route('products.categories') }}" class="btn-sky">
                العودة إلى الأصناف
            </a>
        </div>

        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="product-card">

                        <div class="product-body">
                            <h3>{{ $product->name }}</h3>

                            <div class="product-price">
                                {{ number_format($product->price, 2) }}
                            </div>

                            <div class="product-meta">
                                <span>الكمية: {{ $product->quantity }}</span>
                                <span>
                                    {{ $product->quantity > 0 ? 'متوفر' : 'غير متوفر' }}
                                </span>
                            </div>

                            <a href="{{ route('product.show', $product->id) }}"
                               class="btn-sky w-100 text-center">
                                عرض التفاصيل
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <h4>لا توجد منتجات في هذا الصنف حالياً.</h4>
                        <p>يمكنك إضافة منتجات جديدة من لوحة التحكم.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $products->links() }}
        </div>

    </div>
</section>

@endsection