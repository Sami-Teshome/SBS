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
<div class="overlay"></div>
<div class="hamburger_menu"> 
    
     <button class="hamburger">☰</button>

            <nav class="menu">
                <div class="top_menu">
                     <a href="/">SB&S</a>
                    <button class="close_menu">☰</button>
                   
                </div>
                <div class="all_categories">
                    
                    <a href="/"><h3><i class="fa-solid fa-border-all"></i>Alle</h3></a>
                </div>

                <div class="autos">
                    <a href="/category/1"><h3><i class="fa-solid fa-car"></i>Autos</h3></a>
                    
                </div>

                <div class="kleding">
                    <a href="/category/2"><h3><i class="fa-solid fa-shirt"></i>Kleding</h3></a>
                    
                </div>

                <div class="huis_en_wonen">
                    <a href="/category/3"><h3><i class="fa-solid fa-bicycle"></i>Fietsen</h3></a>
                    
                </div>

                <div class="overige">
                    <a href="/category/4"><h3><i class="fa-solid fa-house-user"></i>Wonen</h3></a>
                </div>
                <div class="overige">
                    <a href="/category/4"><h3><i class="fa-regular fa-lightbulb"></i>Overige</h3></a>
                </div>

                @auth
                    <div class="plaats_ad">
                        <a href="/plaats_ad"><h3><i class="fa-brands fa-adversal"></i>Plaats ad </h3></a>
                    </div>
                @else
                    <div class="plaats_ad">
                        <a href="/register"><h3><i class="fa-brands fa-adversal"></i>Plaats ad</h3></a>
                    </div>
                @endauth
            </nav>
    </div>
    <div class="under_header">

        <div class="all_categories">
            
            <a href="/"><h3>Alle</h3></a>
        </div>

        <div class="autos">
            <a href="/category/1"><h3>Autos</h3></a>
            
        </div>

        <div class="kleding">
            <a href="/category/2"><h3>Kleding</h3></a>
            
        </div>

        <div class="huis_en_wonen">
            <a href="/category/3"><h3>Fietsen</h3></a>
            
        </div>

        <div class="overige">
            <a href="/category/4"><h3>Wonen</h3></a>
        </div>
        <div class="overige">
            <a href="/category/4"><h3>Overige</h3></a>
        </div>

        @auth
            <div class="plaats_ad">
                <a href="/plaats_ad"><h3>Plaats </h3></a>
            </div>
        @else
            <div class="plaats_ad">
                <a href="/register"><h3>Plaats</h3></a>
            </div>
        @endauth

       
    </div>

        <div class="all_ads">
            @foreach($ads as $ad)
                <div class="ad">
                     <form action="/favorites" method="POST">
                            @csrf
                            <input type="hidden" name="ad_id" value="{{ $ad->id }}">
                            <button><i class="fa-regular fa-heart"></i></button>
                        </form>
                    <a href="/detail_page/{{ $ad->id }}">
                        <img src="/storage/{{ $ad->image }}" width="150">
                        <div class="ad_info">
                            <h3 class="ad_title">{{ $ad->title }}</h3>
                            <p class="ad_price">€{{ $ad->price }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
         
</body>
</html>