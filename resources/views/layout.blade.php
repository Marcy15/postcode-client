<!doctype html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Posta adatbázis</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="nav">
            <a class="brand" href="{{ route('home') }}">Posta adatbázis</a>
            @if(session()->has('api_token'))
                <form method="post" action="{{ route('logout') }}" class="account">
                    @csrf
                    <span>{{ session('api_email') }}</span>
                    <button class="secondary" type="submit">Kijelentkezés</button>
                </form>
            @else
                <a class="button secondary" href="{{ route('login') }}">Bejelentkezés</a>
            @endif
        </div>
    </header>
    <div class="page">
        <nav class="sidebar" aria-label="Főmenü">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Kezdőlap</a>
            <a href="{{ route('counties.index') }}" @if(request()->routeIs('counties.*')) aria-current="location" @endif>Vármegyék</a>
            <a href="{{ route('cities.index') }}" @if(request()->routeIs('cities.*')) aria-current="location" @endif>Települések</a>
        </nav>
        <main class="wrap">
            @if(session('success'))
                <p class="notice success" role="status">{{ session('success') }}</p>
            @endif
            @if(session('error'))
                <p class="notice error" role="alert">{{ session('error') }}</p>
            @endif
            @if(isset($errors) && $errors->any())
                <div class="notice error" role="alert">
                    <strong>Hibás adatok</strong>
                    <ul>
                        @foreach($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
