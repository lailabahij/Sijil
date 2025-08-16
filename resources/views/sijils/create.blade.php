@extends('layouts.app')

@section('title', 'إضافة مراسلة جديدة')

@section('content')
<style>
    .custom-form {
        width: 100%;
        padding: 20px;
        background-color: #ddd;
        direction: rtl;
        margin: auto;
        box-sizing: border-box;
        font-family: ArabsWell !important;
    }

    .form-line {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 15px;
        justify-content: space-between;
    }

    .form-group {
        display: flex;
        align-items: center;
        width: 48%;
        gap: 10px;
        box-sizing: border-box;
    }

    .form-group label {
        min-width: 100px;
        font-weight: bold;
        white-space: nowrap;
    }

    .form-control {
        flex: 1;
        width: 100%;
        height: 40px;
        padding: 5px 10px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s ease;
        background-color: #f9fafb;
    }

    .form-control:focus {
        border-color: #9333ea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.2);
        background-color: white;
    }

    textarea.form-control {
        height: 60px;
        resize: vertical;
    }

    .custom-title {
        font-size: 24px;
        font-weight: bold;
        color: #333;
        text-align: center;
        margin-bottom: 20px;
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
        .form-group {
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

    <h2 class="custom-title">إضافة مراسلة جديدة</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="direction: rtl;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sijils.store') }}" method="POST">
        @csrf

        <div class="custom-form">
            <div class="form-line">
                <div class="form-group">
                    <label>الرقم التسلسلي:</label>
                    <input type="number" name="custom_id" class="form-control" value="{{ old('custom_id', $sijil->custom_id ?? '') }}">
                </div>
                <div class="form-group">
                    <label>تاريخ الرسالة:</label>
                    <input type="date" name="datemessage" class="form-control" value="{{ old('datemessage', $sijil->datemessage ?? '') }}">
                </div>
            </div>

            <div class="form-line">
                <div class="form-group">
                    <label>تاريخ الوصول:</label>
                    <input type="date" name="daterecieve" class="form-control" value="{{ old('daterecieve', $sijil->daterecieve ?? '') }}">
                </div>
                <div class="form-group">
                    <label>رقم الرسالة:</label>
                    <input type="text" name="messagenumber" required class="form-control" value="{{ old('messagenumber', $sijil->messagenumber ?? '') }}">
                </div>
            </div>

            <div class="form-line">
                <div class="form-group">
                    <label>اسم المرسل:</label>
                    <input type="text" name="sendrName" required class="form-control" value="{{ old('sendrName', $sijil->sendrName ?? '') }}">
                </div>
                <div class="form-group">
                    <label>اسم المرسل إليه:</label>
                    <input type="text" name="receiverName" class="form-control" value="{{ old('receiverName', $sijil->receiverName ?? '') }}">
                </div>
            </div>

            <div class="form-line">
                <div class="form-group">
                    <label>تاريخ الإرسالية:</label>
                    <input type="date" name="datesent" class="form-control" value="{{ old('datesent', $sijil->datesent ?? '') }}">
                </div>
                <div class="form-group">
                    <label>الحالة:</label>
                    <select name="status" class="form-control">
                        <option value="pending" {{ (old('status', $sijil->status ?? '') == 'قيد الانتظار') ? 'selected' : '' }}>قيد الانتظار</option>
                        <option value="completed" {{ (old('status', $sijil->status ?? '') == 'مكتملة ') ? 'selected' : '' }}>مكتملة</option>
                    </select>
                </div>
            </div>

            <div class="form-line">
                <div class="form-group">
                    <label>موضوعها الداخلي:</label>
                    <textarea name="subjectin" class="form-control">{{ old('subjectin', $sijil->subjectin ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label>موضوعها الخارجي:</label>
                    <textarea name="subjectout" class="form-control">{{ old('subjectout', $sijil->subjectout ?? '') }}</textarea>
                </div>
            </div>

            <div class="form-line">
                <div class="form-group">
                    <label>النتيجة:</label>
                    <textarea name="subjectresult" class="form-control">{{ old('subjectresult', $sijil->subjectresult ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label>ملاحظات:</label>
                    <textarea name="notes" class="form-control">{{ old('notes', $sijil->notes ?? '') }}</textarea>
                </div>
            </div>

            <button type="submit" class="custom-button">حفظ</button>
        </div>
    </form>
</div>
@endsection
