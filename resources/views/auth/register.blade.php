@extends('layouts.auth')

@section('title', 'Регистрация')

@section('content')
<div class="w-full max-w-md">
    <div class="bg-white rounded-lg shadow-lg p-6 md:p-8">
        <h2 class="text-2xl font-bold text-center mb-6">Регистрация</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <input name="name" placeholder="Имя" required class="input">
            <input name="email" type="email" placeholder="Email" required class="input">
            <input name="password" type="password" placeholder="Пароль" required class="input">
            <input name="password_confirmation" type="password" placeholder="Повтор пароля" required class="input">

            <button class="w-full bg-blue-600 text-white py-3 rounded-lg mt-4">
                Зарегистрироваться
            </button>
        </form>
    </div>
</div>
@endsection
