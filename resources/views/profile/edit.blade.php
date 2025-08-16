@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        👤 الملف الشخصي
    </h2>
@endsection

@section('content')

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow sm:rounded-lg">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>
    </div>
@endsection
