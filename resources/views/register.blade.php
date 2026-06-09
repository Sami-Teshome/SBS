<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    @include('header')
    <div class="register_hier"><h3>Register hier</h3></div>
    <div class="register">
        <form action="/register" method="POST" >
         @csrf
            Name:
            <input type="text" name="name" placeholder="name">
            Email Adress:
            <input type="text" name="email" placeholder="email">
            Password:
            <input type="password" name="password" placeholder="password">
            <button>Register</button> <br>
            @error('name')
                <p class="error_message">{{ $message }}</p>
            @enderror

            @error('email')
                <p class="error_message">{{ $message }}</p>
            @enderror

            @error('password')
                <p class="error_message">{{ $message }}</p>
            @enderror
        </form>
        <i><a href="login">log in here if you have an acount</a></i>
    </div>

   
    
</body>
</html>