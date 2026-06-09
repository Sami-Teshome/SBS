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
<div class="profile">

    <div class="left_profile">

        <h3>Account</h3>
       <button>
            <i class="fa-regular fa-address-book"></i>
            <a href="/profile">Profile</a>
        </button>

        <h3>Verkopen</h3>
        <button>
            <i class="fa-brands fa-adversal"></i>
            <a href="/mijnadvertentie">Mijn Advertentie</a>
        </button>

        <h3>Kopen</h3>
        <button>
            <i class="fa-solid fa-heart"></i>
            <a href="/favorieten">Favorieten</a>
        </button>

        <h3>Log Out</h3>
      <form action="/logout" method="POST">
            @csrf
            <button><i class="fa-solid fa-arrow-right-from-bracket"></i>Log Out</button>
        </form>
        

    </div>

     <div class="right_profile">
            <div class="my_profile">
                <img class="profile_profileimg" src="{{ auth()->user()->profile_pic ?? '/default.png' }}" >
                <div class="pic_profile">
                <h3>
                    <form action="/change/profilepic" method="POST" enctype="multipart/form-data">
                    @csrf

                        <input type="file" name="changeProfilepic">

                        <button type="submit">Save</button> <br>
                        @error('changeProfilepic')<br>
                            <p class="error_message">{{ $message }}</p>
                        @enderror
                    </form>

                </h3>
            </div>

            <form action="/profile/update" method="POST">
            @csrf
                <div class="user_info">
                    <h3>Name: 
                        <span id="nameText">{{ auth()->user()->name }}</span>
                        <input name="profileName" type="text" id="nameInput" value="{{ auth()->user()->name }}" style="display:none;">
                    </h3> 
                        

                    <h3> Email:
                        <span id="emailText">{{ auth()->user()->email }}</span>
                        <input name="profileEmail" type="email" id="emailInput" value="{{ auth()->user()->email }}" style="display:none;">
                    </h3>
                    
                    <h3>Address:
                        <span id="addressText">{{ auth()->user()->address }}</span>
                        <input name="profileAddress" type="text" id="addressInput" value="{{ auth()->user()->address }}" style="display:none;">
                    </h3>

                    <h3>Mobile Nr:
                        <span id="phoneText">{{ auth()->user()->phone_number }}</span>
                        <input name="profileNr" type="number" id="phoneInput" value="{{ auth()->user()->phone_number }}" style="display:none;">
                    </h3>
                        
                    <h3>City:
                        <span id="cityText">{{ auth()->user()->city }}</span>
                        <input name="profileCity" type="text" id="cityInput" value="{{ auth()->user()->city }}" style="display:none;">
                    </h3>
                        
                    <h3>Birthday:
                        <span id="birthdayText">{{ auth()->user()->birthday }}</span>
                        <input name="profileBirthday" type="date" id="birthdayInput" value="{{ auth()->user()->birthday }}" style="display:none;">
                    </h3> 

                    <button type="submit" id="saveBtn" style="display:none;">Save</button>

                </div>
            </form>
    </div>

 </div>
    <div class="actions">
        <h3><strong>Actions</strong></h3>
        <h1 onclick="toggleEdit()">
            <span><i class="fa-regular fa-pen-to-square"></i>Edit profile</span>
        </h1>
        <h1><span><i class="fa-solid fa-lock"></i>Change Password</span></h1>
        <h1><span><i class="fa-regular fa-address-book"></i>Change profile picture</span></h1>
        <h1><span><i class="fa-solid fa-delete-left"></i>Delete account</span></h1>

        
    </div>
</body>
</html>