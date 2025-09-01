@extends('layouts.app')

@section('title', 'تواصل معنا')

@section('content')
<section style="max-width: 600px; margin: auto; direction: rtl; font-family: 'Cairo', sans-serif; background-color: #fdf7f7; padding: 2rem; border-radius: 12px; box-shadow: 0 0 10px rgba(0,0,0,0.08);">

    <h2 style="color:#6a0f1c; text-align:center; margin-bottom: 1rem;">تواصل معنا</h2>
    <p style="text-align: center; margin-bottom: 1.5rem;">✉️ لأي استفسارات، راسلنا عبر النموذج التالي:</p>

    {{-- رسالة النجاح بعد الإرسال --}}
    @if (session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; text-align:center;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact.submit') }}" method="POST">
        @csrf

        <div style="margin-bottom: 1rem;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">اسمك</label>
            <input type="text" name="name" required class="form-input" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">البريد الإلكتروني</label>
            <input type="email" name="email" required class="form-input" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">رسالتك</label>
            <textarea name="message" rows="5" required class="form-input" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;"></textarea>
        </div>

        <div style="text-align: center;">
            <button type="submit" class="btn">إرسال</button>
        </div>
    </form>

    <!-- معلومات إضافية -->
    <div style="margin-top: 2rem; text-align:center; line-height: 2;">
        <p>📧 palqassim@gmail.com</p>
        <p>📱 +966 55 449 8558</p>
        <p>📍 السعودية، القصيم</p>
    </div>
</section>
@endsection
