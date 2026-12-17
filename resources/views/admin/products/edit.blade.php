@extends('layouts.admin')

@section('title', 'تعديل منتج')

@section('page-heading', 'تعديل المنتج')

@section('content')

<div class="card shadow-sm p-4">

    <form method="POST"
          action="{{ route('admin.products.update', $product) }}">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">اسم المنتج</label>

                <input name="name"
                       value="{{ old('name', $product->name) }}"
                       class="form-control @error('name') is-invalid @enderror">

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">الصنف</label>

                <select name="category_id"
                        class="form-select @error('category_id') is-invalid @enderror">

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">الكمية</label>

                <input type="number"
                       name="quantity"
                       min="0"
                       value="{{ old('quantity', $product->quantity) }}"
                       class="form-control @error('quantity') is-invalid @enderror">

                @error('quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">السعر</label>

                <input type="number"
                       step="0.01"
                       min="0"
                       name="price"
                       value="{{ old('price', $product->price) }}"
                       class="form-control @error('price') is-invalid @enderror">

                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">الوصف</label>

                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description', $product->description) }}</textarea>
            </div>

        </div>

        <button type="submit" class="btn btn-main">
            حفظ التعديلات
        </button>

        <a href="{{ route('admin.products.index') }}"
           class="btn btn-secondary">
            رجوع
        </a>

    </form>

</div>

@endsection