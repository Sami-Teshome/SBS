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
    <div class="register_hier"><h3>Log In</h3></div>
    <div class="register">
        <form action="/login" method="POST" >
         @csrf

           

            Email Adress:
            <input type="text" name="loginemail" placeholder="email">
            Password:
            <input type="password" name="loginpassword" placeholder="password">
            <button>Log In</button> <br>

            @error('loginemail')
                <p class="error_message">{{ $message }}</p>
            @enderror

            @error('login')
                <p class="error_message">{{ $message }}</p>
            @enderror
        </form>
        <i><a href="register">register here if you dont have an acount</a></i>
    </div>

   
    
</body>
</html>