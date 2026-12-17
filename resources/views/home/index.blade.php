@extends('layouts.site')

@section('title', 'الرئيسية | متجر الساحل')

@section('content')

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-label">AL SAHEL STORE</div>

            <h1>
                تسوّق أفضل
                <span>المنتجات</span>
                بأفضل الأسعار
            </h1>

            <p>
                اكتشف مجموعة مميزة من الإلكترونيات والملابس والإكسسوارات.
                نوفر لك منتجات متنوعة تناسب احتياجاتك.
            </p>

            <a href="{{ route('products.categories') }}" class="btn-sky">
                تصفح المنتجات ←
            </a>
        </div>
    </div>
</section>

<section class="section" id="categories">
    <div class="container">

        <div class="section-heading">
            <small>EXPLORE OUR CATEGORIES</small>
            <h2>تصفح أصناف المتجر</h2>
            <p>اختر الصنف الذي تبحث عنه للوصول إلى المنتجات المتوفرة.</p>
        </div>

        <div class="row g-4">
            @foreach($categories as $category)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('products.category', $category->id) }}"
                       class="category-card">

                        <div class="category-icon">🛍</div>
                        <h3>{{ $category->name }}</h3>

                        <span class="category-count">
                            {{ $category->products->count() }} منتج
                        </span>
                    </a>
                </div>
            @endforeach
        </div>

    </div>
</section>

<section class="section section-light" id="products">
    <div class="container">

        <div class="section-heading">
            <small>RECENT PRODUCTS</small>
            <h2>المنتجات</h2>
            <p>اختر الصنف لعرض المنتجات التابعة له.</p>
        </div>

        <form method="GET" action="{{ route('products.index') }}#products" class="row g-2 align-items-end mb-4">
            <div class="col-sm-6 col-lg-4">
                <label for="category_id" class="form-label">الصنف</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">كل الأصناف</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected($selectedCategory == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary" type="submit">عرض</button>
            </div>
        </form>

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
                                <span>{{ $product->category->name ?? '' }}</span>
                                <span>
                                    {{ $product->quantity > 0 ? 'متوفر' : 'غير متوفر' }}
                                </span>
                            </div>

                            <a href="{{ route('product.show', $product->id) }}"
                               class="btn-sky w-100 text-center">
                                التفاصيل
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        لا توجد منتجات مضافة حالياً.
                    </div>
                </div>
            @endforelse
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $products->links() }}</div>
    </div>
</section>

<section class="section" id="about">
    <div class="container text-center">
        <div class="section-heading">
            <small>ABOUT AL SAHEL</small>
            <h2>متجر الساحل</h2>
            <p>
                متجر إلكتروني لعرض المنتجات وتنظيمها حسب الأصناف،
                لتسهيل التسوق والوصول إلى تفاصيل كل منتج.
            </p>
        </div>
    </div>
</section>

@endsection