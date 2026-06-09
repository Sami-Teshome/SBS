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
<div class="ads">
    <div> <h3>Wat will je verkopen</h3></div>
    <div class="ads_invullen">
        <form action="/ads" method="POST" enctype="multipart/form-data">
            @csrf
            <h1>Title</h1>
            <input type="text" name="title" required> <br>

            <h1>Prijs</h1>
            <input type="number" name="price" required> <br>

            <h1>Beschrijving</h1>
            <input type="text" name="description" required><br>

            <h1>Foto</h1>
            <input type="file" name="image" required> <br>

             <h1>Categorie</h1>
            <select name="category_id">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select> <br>
            
            <button type="submit">Advertentie plaatsen</button>
    
                @error('title')
                    <p class="error_message">{{ $message }}</p>
                @enderror

                @error('description')
                    <p class="error_message">{{ $message }}</p>
                @enderror

                @error('image')
                    <p class="error_message">{{ $message }}</p>
                @enderror
    
            
        </form>
    </div>
</div>
    
</body>
</html>