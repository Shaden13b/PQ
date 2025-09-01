@extends('layouts.app')

@section('title', 'سجّل الآن')

@section('content')
<section style="max-width: 600px; margin: auto; direction: rtl; font-family: 'Cairo', sans-serif; background-color: #fdf7f7; padding: 2rem; border-radius: 12px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">

    <h2 style="color:#6a0f1c; text-align:center; margin-bottom: 1.5rem;">نموذج التسجيل</h2>

    <form action="#" method="POST" enctype="multipart/form-data">
        {{-- @csrf --}}
        
        <div style="margin-bottom: 1rem;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">الاسم الكامل</label>
            <input type="text" name="name" required class="form-input" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">البريد الإلكتروني</label>
            <input type="email" name="email" required class="form-input" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">رقم الجوال</label>
            <input type="text" name="phone" required class="form-input" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">الجامعة أو الكلية</label>
            <input type="text" name="university" required class="form-input" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">السيرة الذاتية (PDF)</label>
            <input type="file" name="cv" accept=".pdf" class="form-input" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <button type="submit" class="btn-custom">
    إرسال
</button>

        </div>
    </form>
</section>
@endsection
