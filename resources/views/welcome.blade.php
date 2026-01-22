@extends('layouts.auth')

@section('title', 'Городской пассажирский транспорт')

@section('content')
<div class="w-full max-w-xl text-center">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">
        Информационная система городского транспорта
    </h1>

    <p class="text-gray-700 mb-8">
        Веб-сервис для учета маршрутов, остановок и временных интервалов движения
        городского пассажирского транспорта.
    </p>

    @auth
        <a href="/dashboard"
           class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold">
            Перейти в систему
        </a>
    @else
        <a href="{{ route('login.form') }}"
           class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold">
            Войти
        </a>
    @endauth
</div>
@endsection