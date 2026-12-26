<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini POS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
</head>
<body class="max-w-3xl mx-auto p-4">
    @auth
    <form method="POST" action="/logout" class="text-right mb-2">
        @csrf
        <button class="text-sm text-red-600 font-semibold">Logout</button>
    </form>
    <nav class="flex gap-2 mb-6 p-1 bg-gray-100 rounded-xl">
        @foreach(['/' => 'POS', 'products' => 'Inventory', 'sales' => 'Sales / Returns'] as $path => $label)
            <a href="{{ url($path) }}"
            @if(request()->is($path)) aria-current="page" @endif
            class="flex-1 text-center rounded-lg px-4 py-2 font-semibold transition focus-visible:outline-2 focus-visible:outline-blue-600
                    {{ request()->is($path) ? 'bg-blue-600 text-white shadow' : 'text-gray-700 hover:bg-white hover:shadow-sm' }}">
                {{ $label }}
            </a>
        @endforeach
    </nav>
    @endauth
    @if(session('ok'))
    <p x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)"
       x-show="show" x-transition class="bg-green-100 p-2 mb-3">{{ session('ok') }}</p>
    @endif
    @if($errors->any())
        <p x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)"
        x-show="show" x-transition class="bg-red-100 p-2 mb-3">{{ $errors->first() }}</p>
    @endif
    @yield('content')
</body>
</html>
