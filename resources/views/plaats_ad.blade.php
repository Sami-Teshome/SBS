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
        <form action="ads" method="POST" enctype="multipart/form-data">
            <label for="">Naam</label><br>
            <input type="text" name="name" > <br>

            <label for="">Prijs</label> <br>
            <input type="number" name="Prijs" > <br>

            <label for="">Categorie</label><br>
            <select name="categorie" >
                <option value="autos">Auto's</option>
                <option value="kleding">Kleding</option>
                <option value="huisenwonen">Huis en Wonen </option>
            </select> <br>

            <label for="">Foto</label><br>
            <input type="file" name="foto" > <br>

            <label for="">Beschrijving</label><br>
            <input type="text" name="beschrijving" ><br>
            
            <button type="submit">Advertentie plaatsen</button>
        </form>
    </div>
</div>
    
</body>
</html>