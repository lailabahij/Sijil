<style>
    body {
        font-family: 'Cairo', sans-serif;
        background-color: #f8f9fa;
        padding-top:50px; /* Pour les deux headers */
    }

    .nav-link {
        color: white !important;
        font-weight: 500;
        font-size: 1rem;
        padding: 8px 12px;
        border-radius: 6px;
        transition: background 0.3s ease;
    }

    .header-top {
        background-color: #f5f9ff;
        color: #ffc221;
        padding: 10px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #ddd;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1050;
        font-family: ArabsWell !important;
    }

    .header-top img {
        height: 35px;
        margin-right: 10px;
    }

    .header-top .title {
        font-size: 1.2rem;
        font-weight: bold;
        white-space: nowrap;
    }

    .mobile-menu {
        background-color:#003566;
        padding: 15px;
        color: #ffc221;
        border-top: 1px solid #ddd;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
        align-items: center;
        gap: 10px;
        margin-top: 0; /* Plus d'espace vide */
        font-family: ArabsWell !important;
    }

    .mobile-menu a {
        font-weight: 500;
        padding: 8px 12px;
        color: #ffc221;
        display: inline-block;
        white-space: nowrap;
    }

    .navbar-collapse {
        display: flex;
        justify-content: flex-start;
        gap: 20px;
    }

    .mobile-menu .user-info {
        margin-bottom: 10px;
    }
    .add{
        font-size: 1.2rem;
        font-weight: bold;
        white-space: nowrap;
    }
    .title1{
        color:#003566;
        font-family: ArabsWell !important;
    }
</style>

<!-- Header supérieur (logo + titre) -->
<div class="header-top">

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <a  class="title" href="{{ route('logout') }}" class="d-block py-1 text-danger" onclick="event.preventDefault(); this.closest('form').submit();">  تسجيل الخروج  <i class="fas fa-sign-in-alt fa-1x"></i></a>
        </form>
        <a  class="title" href="{{ route('profile.edit') }}" class="d-block py-1"> الملف الشخصي <i class="fas fa-user-circle fa-1x"></i> </a>

        <div class="title">المحكمة الابتدائية<span class="title1"> سوق السبت اولاد النمة</span>
         </div>
    <div class="d-flex align-items-center">

        <span class="title">نظام إدارة المراسلات</span>
    </div>
    <img src="images/wizara.svg" alt="Logo">

</div>

<!-- Header secondaire (menu) -->
<nav x-data="{ open: false }" class="bg-primary text-white border-b border-primary fixed-top" style="top: 60px;">
    <div class="mobile-menu d-lg-none" :class="{ 'd-block': open, 'd-none': !open }">
        <div class="d-none d-lg-block ms-3">
            <select class="form-select bg-light text-dark" onchange="location = this.value;">
                <option selected disabled>📁   السجلات</option>
                <option value="{{ route('sijils.index', ['type' => 'الوارد']) }}">📥📤 سجل الوارد والصادر</option>

            </select>
        </div>

        <a  class="add"href="{{ route('sijils.create') }}" class="btn btn-warning">إضافة مراسلة جديدة  <i class="fas fa-plus fa-1x"></i></a>
        <a  class="add" href="{{ route('sijils.index') }}" class="btn btn-warning"> الصفحة الرئيسية <i class="fas fa-home fa-1x"></i></a>
        <hr>

    </div>
</nav>
