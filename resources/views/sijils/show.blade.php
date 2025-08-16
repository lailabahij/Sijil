@extends('layouts.app')

@section('title', 'عرض المراسلة')

@section('content')
<style>
    .show-container {
        width: 100%;
        padding: 20px;
        background-color: #f8f9fa;
        direction: rtl;
        margin: auto;
        box-sizing: border-box;
        font-family: ArabsWell !important;
    }

    .show-title {
        font-size: 24px;
        font-weight: bold;
        color: #333;
        text-align: center;
        margin-bottom: 20px;
    }

    .show-content {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .show-item {
        width: 48%;
        box-sizing: border-box;
    }

    .show-item label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    .show-item p {
        background-color: #f9fafb;
        padding: 10px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 16px;
        word-wrap: break-word;
    }

    .custom-button {
        padding: 10px 20px;
        font-size: 16px;
        background-color: #ffc221;
        border-color: #ffc221;
        border-radius: 5px;
        color: white;
        cursor: pointer;
        transition: background-color 0.3s, border-color 0.3s;
        display: inline-block;
        margin-top: 20px;
    }

    .custom-button:hover {
        background-color: #dda50c;
        border-color: #dda50c;
    }

    .custom-button:focus {
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(38, 143, 255, 0.5);
    }

    @media (max-width: 768px) {
        .show-item {
            width: 100%;
        }
    }
</style>

<div class="container">
    <button class="btn btn-lg mt-3 px-4 py-2 rounded-pill shadow-sm"
            style="background-color: #ffc221; border-color: #ffc221; color: white;"
            onclick="showView('main')">
        <a href="{{ route('sijils.index') }}">العودة الى الصفحة الرئيسية </a>
        <i class="fas fa-arrow-right"></i>
    </button>

    <h2 class="show-title">تفاصيل المراسلة</h2>

    <div class="show-container">
        <div class="show-content">
            <div class="show-item">
                <label>الرقم التسلسلي:</label>
                <p>{{ $sijil->custom_id }}</p>
            </div>
            <div class="show-item">
                <label>تاريخ الرسالة:</label>
                <p>{{ $sijil->datemessage }}</p>
            </div>
        </div>

        <div class="show-content">
            <div class="show-item">
                <label>تاريخ الوصول:</label>
                <p>{{ $sijil->daterecieve }}</p>
            </div>
            <div class="show-item">
                <label>رقم الرسالة:</label>
                <p>{{ $sijil->messagenumber }}</p>
            </div>
        </div>

        <div class="show-content">
            <div class="show-item">
                <label>اسم المرسل:</label>
                <p>{{ $sijil->sendrName }}</p>
            </div>
            <div class="show-item">
                <label>اسم المرسل إليه:</label>
                <p>{{ $sijil->receiverName }}</p>
            </div>
        </div>

        <div class="show-content">
            <div class="show-item">
                <label>تاريخ الإرسالية:</label>
                <p>{{ $sijil->datesent }}</p>
            </div>
            <div class="show-item">
                <label>الحالة:</label>
                <p>{{ $sijil->status == 'pending' ? 'قيد الانتظار' : 'مكتملة' }}</p>
            </div>
        </div>

        <div class="show-content">
            <div class="show-item">
                <label>موضوعها الداخلي:</label>
                <p>{{ $sijil->subjectin }}</p>
            </div>
            <div class="show-item">
                <label>موضوعها الخارجي:</label>
                <p>{{ $sijil->subjectout }}</p>
            </div>
        </div>

        <div class="show-content">
            <div class="show-item">
                <label>النتيجة:</label>
                <p>{{ $sijil->subjectresult }}</p>
            </div>
            <div class="show-item">
                <label>ملاحظات:</label>
                <p>{{ $sijil->notes }}</p>
            </div>
        </div>

        <button class="custom-button">
            <a href="{{ route('sijils.edit', $sijil->id) }}" style="color: white; text-decoration: none;">
                تعديل المراسلة
            </a>
        </button>
    </div>
</div>
@endsection
