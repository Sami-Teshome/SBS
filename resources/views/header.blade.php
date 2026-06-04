<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>header</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
    <div class="header">
        <div class="left_header">
            <a href="/"><h3>SB&S</h3></a>
        </div>

        <div class="middle_header">
            <form action="search-products" method="get">
                @csrf
                <input 
                    type="text"
                    name="search"
                    placeholder="search"
                    required
                >
                <button type="submit">Search</button>
            </form>
        </div>

       <div class="right_header">

    @auth
        <a href="/profile">
            <img class="header_profileimg" src="{{ auth()->user()->profile_pic ?? '/default.png' }}" >
        </a>
    @endauth

    @guest
        <a href="/register">
            <button>Inloggen / registreren</button>
        </a>
    @endguest

</div>
    </div>
</body>
</html>