@extends('layout')
@section('content')
<form method="POST" action="/login" class="max-w-sm mx-auto mt-16 space-y-3">
    @csrf
    <h1 class="text-2xl font-bold">Login</h1>
    <input placeholder="test@example.com"name="email" type="email" value="{{ old('email') }}" placeholder="Email" required autofocus class="border rounded-lg p-2 w-full">
    <input password="password" name="password" type="password" placeholder="Password" required class="border rounded-lg p-2 w-full">
    <button class="bg-blue-600 text-white rounded-lg p-2 w-full font-semibold">Sign in</button>
</form>
@endsection
