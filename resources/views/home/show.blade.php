@extends('layouts.site')

@section('title', $product->name . ' | متجر الساحل')

@section('content')

<section class="page-banner">
    <div class="container">
        <h1>{{ $product->name }}</h1>
        <p>تفاصيل المنتج | Product Details</p>
    </div>
</section>

<section class="section section-light">
    <div class="container">

        <div class="detail-box">

            <h2 class="fw-bold">{{ $product->name }}</h2>

            <h3 class="product-price">
                {{ number_format($product->price, 2) }}
            </h3>

            <hr>

            <div class="row g-3">
                <div class="col-md-4">
                    <strong>الصنف:</strong>
                    {{ $product->category->name ?? 'غير محدد' }}
                </div>

                <div class="col-md-4">
                    <strong>الكمية المتوفرة:</strong>
                    {{ $product->quantity }}
                </div>

                <div class="col-md-4">
                    <strong>الحالة:</strong>
                    {{ $product->quantity > 0 ? 'متوفر' : 'غير متوفر' }}
                </div>
            </div>

            <hr>

            <h4 class="fw-bold">وصف المنتج</h4>

            <p class="text-secondary">
                {{ $product->description ?: 'لا يوجد وصف إضافي لهذا المنتج.' }}
            </p>

            <a href="{{ route('products.category', $product->category_id) }}"
               class="btn btn-outline-secondary mt-4">
                العودة إلى الصنف
            </a>

        </div>

    </div>
</section>

@endsection
