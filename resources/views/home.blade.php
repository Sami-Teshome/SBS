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
    
    <div class="under_header">
        <div class="all_categories">
            
            <a href="/"><h3>Alle categorieen</h3></a>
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
            <a href="/category/4"><h3>Huis en Wonen</h3></a>
        </div>
        <div class="overige">
            <a href="/category/4"><h3>Overige</h3></a>
        </div>

        @auth
            <div class="plaats_ad">
                <a href="/plaats_ad"><h3>Plaats Advertentie</h3></a>
            </div>
        @else
            <div class="plaats_ad">
                <a href="/register"><h3>Plaats Advertentie</h3></a>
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