@extends('layouts.app')

@section('title', 'تعديل المراسلة')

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

    @media (max-width: 768px) {
        .form-group {
            width: 100%;
        }
    }
</style>

<div class="container">
    <h2 class="custom-title">تعديل المراسلة</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul style="direction: rtl;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('sijils.update', $sijil->id) }}" class="custom-form">

            @csrf
            @method('PUT')

        <div class="form-line">
            <div class="form-group">
                <label for="messagenumber">رقم الرسالة:</label>
                <input type="text" id="messagenumber" name="messagenumber" class="form-control" value="{{ old('messagenumber', $sijil->messagenumber) }}" >
            </div>

            <div class="form-group">
                <label for="sendrName">المرسل:</label>
                <input type="text" id="sendrName" name="sendrName" class="form-control" value="{{ old('sendrName', $sijil->sendrName) }}" >
            </div>

            <div class="form-group">
                <label for="subjectin">الموضوع الداخلي:</label>
                <input type="text" id="subjectin" name="subjectin" class="form-control" value="{{ old('subjectin', $sijil->subjectin) }}">
            </div>

            <div class="form-group">
                <label for="daterecieve">تاريخ الوصول:</label>
                <input type="date" id="daterecieve" name="daterecieve" class="form-control" value="{{ old('daterecieve', $sijil->daterecieve) }}">
            </div>

            <div class="form-group">
                <label for="receiverName">المرسل إليه:</label>
                <input type="text" id="receiverName" name="receiverName" class="form-control" value="{{ old('receiverName', $sijil->receiverName) }}">
            </div>

            <div class="form-group">
                <label for="subjectout">الموضوع الخارجي:</label>
                <input type="text" id="subjectout" name="subjectout" class="form-control" value="{{ old('subjectout', $sijil->subjectout) }}">
            </div>

            <div class="form-group">
                <label for="subjectresult">النتيجة:</label>
                <input type="text" id="subjectresult" name="subjectresult" class="form-control" value="{{ old('subjectresult', $sijil->subjectresult) }}">
            </div>

            <div class="form-group">
                <label for="status">الحالة:</label>
                <select id="status" name="status" class="form-control" >
                    <option value="">-- اختر الحالة --</option>
                    <option value="pending" {{ old('status', $sijil->status) == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                    <option value="completed" {{ old('status', $sijil->status) == 'completed' ? 'selected' : '' }}>مكتملة</option>
                </select>
            </div>

            <div class="form-group">
                <label for="datemessage">تاريخ الرسالة:</label>
                <input type="date" id="datemessage" name="datemessage" class="form-control" value="{{ old('datemessage', $sijil->datemessage) }}" >
            </div>

            <div class="form-group">
                <label for="notes">ملاحظات:</label>
                <textarea id="notes" name="notes" class="form-control">{{ old('notes', $sijil->notes) }}</textarea>
            </div>

            <div class="form-group">
                <label for="custom_id">الرقم المخصص:</label>
                <input type="text" id="custom_id" name="custom_id" class="form-control" value="{{ old('custom_id', $sijil->custom_id) }}" >
            </div>
        </div>

        <button type="submit" class="custom-button mt-3">تحديث</button>
        <button type="reset" class="custom-button mt-3"> <a href="{{ route('sijils.index') }}" >إلغاء</a></button>

    </form>
</div>
@endsection
