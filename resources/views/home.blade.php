@extends('layouts.app')

@section('content')
<h1 class="text-2xl">Ты вошёл 👍</h1>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="mt-4 bg-red-600 text-white px-4 py-2">Выйти</button>
</form>
@endsection
