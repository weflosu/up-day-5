<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <script src="{{ asset('assets/js/bootstrap.bundle.js') }}"></script>
    <title>@yield('title', 'Главная страница')</title>
</head>
<body>
    <div class="container">

        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Конференции.РФ</a>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        @auth()
                        @if(auth()->user()->isAdmin)
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="{{route('orders')}}">Панель администратора</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{route('createorder')}}">Создание заявки</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('orders')}}">Мои заявки</a>
                        </li>
                            @endauth
                    </ul>
                </div>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @guest()
                    <li class="nav-item">
                        <a class="btn green me-2" aria-current="page" href="{{route('auth')}}">Авторизация</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-green" href="{{route('reg')}}">Регистрация</a>
                    </li>
                    @endguest
                    @auth()
                    <li class="nav-item">
                        <a class="btn btn-danger" href="{{route('logout')}}">Выход</a>
                    </li>
                        @endauth
                </ul>
            </div>
        </nav>


        @yield('content')
    </div>
</body>
</html>
