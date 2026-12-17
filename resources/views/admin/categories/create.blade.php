@extends('layouts.admin')

@section('title', 'إضافة صنف')

@section('page-heading', 'إضافة صنف جديد')

@section('content')
<div class="card shadow-sm p-4">

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">اسم الصنف</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-main">حفظ</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>
@endsection
