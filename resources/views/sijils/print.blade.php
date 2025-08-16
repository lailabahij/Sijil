<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة المراسلة</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
            text-align: right;
            margin: 0;
            padding: 20px;
        }

        .print-container {
            width: 100%;
            max-width: 800px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            background-color: #f4f4f4;
            box-sizing: border-box;
        }

        .print-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .details {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .details div {
            width: 48%;
            margin-bottom: 10px;
        }

        .details label {
            font-weight: bold;
        }

        .details p {
            background-color: #fff;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        /* Style pour l'impression */
        @media print {
            body {
                padding: 0;
            }
            .print-container {
                border: none;
                background-color: white;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="print-container">
        <h2>تفاصيل المراسلة</h2>

        <div class="details">
            <div>
                <label>الرقم التسلسلي:</label>
                <p>{{ $sijil->custom_id }}</p>
            </div>
            <div>
                <label>تاريخ الرسالة:</label>
                <p>{{ $sijil->datemessage }}</p>
            </div>
        </div>

        <div class="details">
            <div>
                <label>تاريخ الوصول:</label>
                <p>{{ $sijil->daterecieve }}</p>
            </div>
            <div>
                <label>رقم الرسالة:</label>
                <p>{{ $sijil->messagenumber }}</p>
            </div>
        </div>

        <div class="details">
            <div>
                <label>اسم المرسل:</label>
                <p>{{ $sijil->sendrName }}</p>
            </div>
            <div>
                <label>اسم المرسل إليه:</label>
                <p>{{ $sijil->receiverName }}</p>
            </div>
        </div>

        <div class="details">
            <div>
                <label>تاريخ الإرسالية:</label>
                <p>{{ $sijil->datesent }}</p>
            </div>
            <div>
                <label>الحالة:</label>
                <p>{{ $sijil->status == 'pending' ? 'قيد الانتظار' : 'مكتملة' }}</p>
            </div>
        </div>

        <div class="details">
            <div>
                <label>موضوعها الداخلي:</label>
                <p>{{ $sijil->subjectin }}</p>
            </div>
            <div>
                <label>موضوعها الخارجي:</label>
                <p>{{ $sijil->subjectout }}</p>
            </div>
        </div>

        <div class="details">
            <div>
                <label>النتيجة:</label>
                <p>{{ $sijil->subjectresult }}</p>
            </div>
            <div>
                <label>ملاحظات:</label>
                <p>{{ $sijil->notes }}</p>
            </div>
        </div>

        <div class="footer">
            <p>تم طباعة هذا التقرير بواسطة النظام</p>
        </div>

        <!-- Bouton d'impression -->
        <button onclick="window.print()" style="display: block; margin: 20px auto; padding: 10px 20px; font-size: 16px; background-color: #28a745; color: white; border: none; border-radius: 5px;">
            طباعة
        </button>
        <button style="display: block; margin: 20px auto; padding: 10px 20px; font-size: 16px; background-color: #28a745; color: white; border: none; border-radius: 5px;"
        onclick="window.location.href='{{ route('sijils.index') }}'">
    <i class="fas fa-arrow-left"></i> العودة الى الصفحة الرئيسية
</button>
    </div>
</body>
</html>
