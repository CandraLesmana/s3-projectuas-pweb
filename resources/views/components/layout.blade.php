@props(['title' => config('app.name')])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <nav class="bg-indigo-700 text-white shadow print:hidden">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="{{ route('home') }}" class="text-lg font-bold">{{ config('app.name') }}</a>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="hover:underline">Home</a>
                @auth
                    <span class="text-sm text-indigo-200">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded bg-white px-4 py-1.5 font-semibold text-indigo-700 hover:bg-indigo-50">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded bg-white px-4 py-1.5 font-semibold text-indigo-700 hover:bg-indigo-50">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 py-8">
        {{ $slot }}
    </main>
</body>
</html>
