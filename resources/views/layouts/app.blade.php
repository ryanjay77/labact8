<!DOCTYPE html>
<html>
<head>
    <title>My Blog App</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<nav style="padding: 20px; background: #222; color: white;">
    @auth
        <a href="{{ route('posts.index') }}" style="margin-right: 20px; color: #fff;">My Blogs</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button style="color:white; background:none; border:none;">Logout</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('login') }}" style="color:white;">Login</a>
        <a href="{{ route('register') }}" style="color:white; margin-left:10px;">Register</a>
    @endguest
</nav>

<div class="container" style="padding: 20px;">
    @if(session('success'))
        <div style="color: green; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>
