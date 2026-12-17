@extends('layouts.site')

@section('title', 'تسجيل الدخول | متجر الساحل')

@section('content')

<section class="auth-section">
    <div class="auth-card">

        <div class="auth-icon">⌂</div>

        <h1 class="auth-title">أهلاً بعودتك</h1>

        <p class="auth-description">
            سجّل دخولك لمتابعة حسابك وإدارة منتجاتك
        </p>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label">البريد الإلكتروني</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="example@email.com"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email">
            </div>

            <div class="mb-4">
                <label class="form-label">كلمة المرور</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="أدخل كلمة المرور"
                    required
                    autocomplete="current-password">
            </div>

            <button type="submit" class="auth-button">
                تسجيل الدخول
            </button>
        </form>

        <div class="text-center mt-4">
            <span class="text-secondary">ليس لديك حساب؟</span>
            <a href="{{ route('register') }}" class="auth-link">
                أنشئ حساباً جديداً
            </a>
        </div>

    </div>
</section>

@endsection