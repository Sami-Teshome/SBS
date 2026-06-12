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

    <div class="terug">
        <a href="/"><h3><i class="fa-solid fa-house"></i></h3></a>
    </div>
    <div class="detail">
        <div class="left_detail">
            <img src="/storage/{{ $ad->image }}" width="150">
            <p>{{ $ad->created_at }}</p>
        </div>

        <div class="right_detail">
            <form action="/favorites" method="POST">
            @csrf
                <input type="hidden" name="ad_id" value="{{ $ad->id }}">
                <button><i class="fa-regular fa-heart"></i></button> bewaar
            </form>
            <h3 class="detail_title">{{ $ad->title }}</h3>
            <p class="detail_price">€{{ $ad->price }}</p>
            <p class="detail_desc">{{ $ad->description }}</p>

            <div class="under_detail">
               
                <img src="{{ $ad->user->profile_pic ?? '/default.png' }}">
                 <p>{{ $ad->user->name}}</p> 
                
            
                <button type="submit">
                    <i class="fa-solid fa-envelope"></i>
                    Bericht
                 </button>
            
                
            </div>
        </div>
    </div>
</body>
</html>