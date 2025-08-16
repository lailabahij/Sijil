@extends('layouts.app')

@section('title', 'قائمة المراسلات')

@section('content')

<!-- ✅ Style personnalisé -->
<style>
    body {
        background-color: #f8f9fa;
        font-family: ArabsWell !important;
    }
    .welcome-message {
        font-size: 1.2rem;
        font-weight: bold;
    }
    .boxSerialnumber {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        background: #ddd;
        padding: 15px;
        border-radius: 8px;
    }
    .serial-number p {
        margin: 0;
        font-weight: bold;
    }
    form.d-inline-flex input[type="text"] {
        width: 60%;
    }
    .table {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-top: 20px;
        border: 1px solid #ddd;
        text-align: center;
    }
    .table th {
        background-color: #343a40;
        color: #fff;
        font-weight: bold;
        padding: 12px 15px;
        text-align: center;
        text-transform: uppercase;
    }
    .table td {
        padding: 10px 15px;
        text-align: center;
        vertical-align: middle;
        border-bottom: 1px solid #ddd;
    }
    .table tbody tr:hover {
        background-color: #fff;
        color: #343a40;
        transition: background-color 0.3s ease;
        cursor: pointer;
    }
    .badge.bg-warning {
        background-color: #ffcc00;
        color: #212529;
        padding: 5px 10px;
        font-size: 0.9rem;
        border-radius: 12px;
    }
    .badge.bg-success {
        background-color: #28a745;
        color: #fff;
        padding: 5px 10px;
        font-size: 0.9rem;
        border-radius: 12px;
    }
    .btn-info,
    .btn-warning,
    .btn-danger {
        font-size: 1rem;
        padding: 8px 16px;
        border-radius: 6px;
    }
    .btn-info {
        background-color: #0dcaf0;
        border-color: #0dcaf0;
        color: #fff;
    }
    .btn-warning {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
    }
    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
        color: #fff;
    }
    .actions {
        display: flex;
        justify-content: center;
        gap: 10px;
    }
    .pagination {
        justify-content: center;
        margin-top: 20px;
    }
    .stat {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px;
        text-align: center;
    }
    .stat:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 16px white;
        border-radius: 10px black;
    }
    .dashboard {
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(50px,1fr));
        gap: 10px;
        margin-bottom: 10px;
        text-align: center;
    }
    .stnumber {
        font-size: 2em;
        font-weight: bold;
        color: #ffc107;
        margin: 10px 0;
    }
    .statlabel {
        color: #212529;
        font-size: 0.9em;
    }
    .namtable {
        font-size: 3.0em;
        margin: 20px 0;
        text-align: center;
        background: #ddd;
        border-radius: 8px;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    .container {
        text-align: center;
    }
</style>

<div class="container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <h1 class="namtable">
        <i>سجل الوارد والصادر</i>
    </h1>

    <div class="dashboard">
        <div class="stat">
            <form method="GET" action="{{ route('sijils.index') }}" class="d-inline-flex mb-2">
                <button type="submit" name="status" value="completed" class="btn btn-success">
                    <i class="fas fa-check-circle fa-2x"></i>
                    <div class="stnumber">{{ $completedCount }}</div>
                    <div class="statlabel">المراسلات المكتملة</div>
                </button>
            </form>
        </div>

        <div class="stat">
            <form method="GET" action="{{ route('sijils.index') }}" class="d-inline-flex mb-2">
                <button type="submit" name="status" value="pending" class="btn btn-success">
                    <i class="fas fa-clock fa-2x"></i>
                    <div class="stnumber">{{ $pendingCount }}</div>
                    <div class="statlabel">قيد الانتظار</div>
                </button>
            </form>
        </div>

        <div class="stat">
            <form method="GET" action="{{ route('sijils.index') }}" class="d-inline-flex mb-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-calendar fa-2x"></i>
                    <div class="stnumber">{{ $todayCount }}</div>
                    <div class="statlabel">مراسلات اليوم</div>
                </button>
            </form>
        </div>

        <div class="stat">
            <form method="GET" action="{{ route('sijils.index') }}" class="d-inline-flex mb-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-envelope-open fa-2x"></i>
                    <div class="stnumber">{{ $totalCount }}</div>
                    <div class="statlabel">كل المراسلات</div>
                </button>
            </form>
        </div>
    </div>
    <br>
    <!-- ✅ Barre de recherche + ajout -->
    <div class="mb-4 text-center">
        <form method="GET" action="{{ route('sijils.index') }}" class="d-inline-flex align-items-center" style="max-width: 600px;">
            <input type="text" name="query"
                   placeholder="ابحث بالمرسل أو رقم الرسالة..."
                   class="form-control me-2"
                   style="border: 1px solid #ccc; border-radius: 20px; padding: 6px 15px; font-size: 14px; box-shadow: none;"
                   value="{{ request('query') }}">

            <input type="submit" class="btn btn-light btn-sm" value="بحث">

            <a href="{{ route('sijils.create') }}" class="btn btn-warning btn-sm ms-2">إضافة مراسلة</a>
        </form>
    </div>

    <div class="boxSerialnumber">
        <div class="serial-number">
            <p>آخر رقم في السجل: <span>{{ $lastSerial }}</span></p>
        </div>
        <div class="serial-number">
            <p>الرقم التسلسلي الشاغر التالي: <span>{{ $nextSerial }}</span></p>
        </div>
    </div>

    @if($sijils->count())
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>إجراءات</th>
                <th>حالة الارسالية</th>
                <th>ملاحظات</th>
                <th>موضوعها</th>
                <th>النتيجة</th>
                <th>اسم المرسل إليه</th>
                <th>تاريخ الإرسالية</th>
                <th>موضوعها</th>
                <th>اسم المرسل</th>
                <th>رقم الرسالة</th>
                <th>تاريخ الوصول</th>
                <th>تاريخ الرسالة</th>
                <th>الرقم التسلسلي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sijils as $sijil)
            <tr>
                <td class="actions">
                    <a href="{{ route('sijils.edit', $sijil->id) }}" class="btn btn-warning">
                        تعديل <i class="fas fa-edit fa-sm"></i>
                    </a>
                    <form action="{{ route('sijils.destroy', $sijil->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                            حذف <i class="fas fa-trash fa-sm"></i>
                        </button>
                    </form>
                   <a href="{{ route('sijils.print', $sijil->id) }}" class="btn btn-info">
                         طباعة<i class="fas fa-print fa-1x"></i>
                    </a>

                </td>
                <td>{{ $sijil->status }}</td>
                <td>{{ $sijil->notes ?? 'لا توجد ملاحظات' }}</td>
                <td>{{ $sijil->subjectin }}</td>
                <td>{{ $sijil->subjectresult }}</td>
                <td>{{ $sijil->receiverName }}</td>
                <td>{{ $sijil->datemessage }}</td>
                <td>{{ $sijil->subjectout }}</td>
                <td>{{ $sijil->sendrName }}</td>
                <td>{{ $sijil->messagenumber }}</td>
                <td>{{ $sijil->daterecieve }}</td>
                <td>{{ $sijil->created_at->format('Y-m-d') }}</td>
                <td>{{ $sijil->id }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination mt-4">
        {{ $sijils->links() }}
    </div>

    @else
        <div class="alert alert-info text-center">لا توجد مراسلات لعرضها حالياً.</div>
    @endif

</div>

@endsection
