<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">


    
    <link href="{{ asset('build/assets/app-C9BXtK88.css') }}" rel="stylesheet" />

 
    <script src="{{ asset('build/assets/app-CJy8ASEk.js') }}" defer></script>
</head>
<body>
    <div id="app">
        <header>
            <nav>
                <a href="{{ url('/') }}">{{ config('app.name', 'Laravel') }}</a>

                @auth
                    <a href="{{ route('todos.index') }}">My Todos</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </nav>
        </header>

        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
