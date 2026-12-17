@extends('layouts.admin')

@section('title', 'تعديل صنف')

@section('page-heading', 'تعديل الصنف')

@section('content')
<div class="card shadow-sm p-4">

    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">اسم الصنف</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-main">تحديث</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>
@endsection
