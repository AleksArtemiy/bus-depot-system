@extends('layouts.auth')

@section('title', 'Вход')

@section('content')
<form method="POST" action="{{ route('login') }}" class="bg-white p-6 rounded shadow">
    @csrf
    <input name="email" placeholder="Email" class="block mb-3 border p-2">
    <input name="password" type="password" placeholder="Пароль" class="block mb-3 border p-2">
    <button class="bg-blue-600 text-white px-4 py-2">Войти</button>
</form>
@endsection
