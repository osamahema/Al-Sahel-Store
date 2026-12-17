@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('page-heading', 'لوحة التحكم')

@section('content')

<div class="row">

    <div class="col-md-6 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5>منتجاتي</h5>
                <h2>{{ $productsCount }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h5>الأصناف</h5>
                <h2>{{ $categoriesCount }}</h2>
            </div>
        </div>
    </div>

</div>

@endsection