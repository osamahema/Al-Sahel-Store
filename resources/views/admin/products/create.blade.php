@extends('layouts.admin')

@section('title', 'إضافة منتج')

@section('page-heading', 'إضافة منتج جديد')

@section('content')

<div class="card shadow-sm p-4">

    <form method="POST"
          action="{{ route('admin.products.store') }}">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">اسم المنتج</label>
                <input name="name"
                       value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror">

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">الصنف</label>

                <select name="category_id"
                        class="form-select @error('category_id') is-invalid @enderror">

                    <option value="">اختر الصنف</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                       value="{{ old('quantity') }}"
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
                       value="{{ old('price') }}"
                       class="form-control @error('price') is-invalid @enderror">

                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">وصف المنتج</label>

                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description') }}</textarea>
            </div>

        </div>

        <button type="submit" class="btn btn-main">
            حفظ المنتج
        </button>

        <a href="{{ route('admin.products.index') }}"
           class="btn btn-secondary">
            رجوع
        </a>

    </form>

</div>

@endsection