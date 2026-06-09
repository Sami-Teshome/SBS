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

         <div class="left_profile">

        <h3>Account</h3>
       <a href="/profile">
            <i class="fa-regular fa-address-book"></i>
            Profile
        </a>

        <h3>Verkopen</h3>
        <a href="/my_ads">
            <i class="fa-brands fa-adversal"></i>
            Mijn Advertentie
        </a>

        <h3>Kopen</h3>
       <a href="/favorite">
            <i class="fa-solid fa-heart"></i>
            Favorieten
        </a>

        <h3>Log Out</h3>
      <form action="/logout" method="POST">
            @csrf
            <button><i class="fa-solid fa-arrow-right-from-bracket"></i>Log Out</button>
        </form>
        

     </div>

        <div class="fav_ads">
            @foreach($favorites as $favorite)
                <div class="ad">
                     <form action="/favorites" method="POST">
                            @csrf
                            <input type="hidden" name="ad_id" value="{{ $favorite->ad->id  }}">
                            <button><i class="fa-regular fa-heart"></i></button>
                        </form>
                    <a href="/detail_page/{{ $favorite->ad->id }}">
                        <img src="/storage/{{ $favorite->ad->image }}" width="150">
                        <div class="ad_info">
                            <h3 class="ad_title">{{ $favorite->ad->title }}</h3>
                            <p class="ad_price">€{{ $favorite->ad->price }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
</body>
</html>