@extends('layouts.site')

@section('title', 'إنشاء حساب | متجر الساحل')

@section('content')

<section class="auth-section">
    <div class="auth-card">

        <div class="auth-icon">✦</div>

        <h1 class="auth-title">أنشئ حسابك</h1>

        <p class="auth-description">
            انضم إلى متجر الساحل وابدأ رحلتك معنا
        </p>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">الاسم الكامل</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="أدخل اسمك الكامل"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name">
            </div>

            <div class="mb-3">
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

            <div class="mb-3">
                <label class="form-label">كلمة المرور</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="أدخل كلمة المرور"
                    required
                    autocomplete="new-password">
            </div>

            <div class="mb-4">
                <label class="form-label">تأكيد كلمة المرور</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="أعد كتابة كلمة المرور"
                    required
                    autocomplete="new-password">
            </div>

            <button type="submit" class="auth-button">
                إنشاء الحساب
            </button>
        </form>

        <div class="text-center mt-4">
            <span class="text-secondary">لديك حساب بالفعل؟</span>
            <a href="{{ route('login') }}" class="auth-link">
                تسجيل الدخول
            </a>
        </div>

    </div>
</section>

@endsection