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
    <div class="search_resultaat"><h2>{{ $ads->count() }} Resultaten voor: {{ $search }} </h2> </div>
    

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