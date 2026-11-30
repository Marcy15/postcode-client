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
        <div class="wrap nav">
            <a class="brand" href="{{ route('home') }}">
                Posta adatbázis
            </a>
            <nav aria-label="Főmenü">
                <a href="{{ route('cities.index') }}" @if(request()->routeIs('cities.*')) aria-current="location" @endif>Települések</a>
                <a href="{{ route('counties.index') }}" @if(request()->routeIs('counties.*')) aria-current="location" @endif>Vármegyék</a>
            </nav>
            @if(session()->has('api_token'))
                <form method="post" action="{{ route('logout') }}" class="account">
                    @csrf
                    <span>{{ session('api_email') }}</span>
                    <button class="secondary" type="submit">Kijelentkezés</button>
                </form>
            @else
                <a class="button secondary" href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Bejelentkezés</a>
            @endif
        </div>
    </header>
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
</body>
</html>
