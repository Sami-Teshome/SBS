<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;

class UserController extends Controller
{
    public function register(Request $request) {
        $incomingFields = $request->validate([
            'name' => ['required', 'min:4', 'max:12', Rule::unique('users', 'name')],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required', 'min:8']
        ]);

        $incomingFields['password'] = bcrypt($incomingFields['password']);
        $incomingFields['profile_pic'] = 'default.png';
        $user = User::create($incomingFields);
        auth()->login($user);
        return redirect('/');
    }

    public function login(Request $request) {
        $incomingFields = $request->validate([
            'loginemail' => ['required', 'email',],
            'loginpassword' => ['required', ]
        ]);

        if (auth()->attempt(['email' => $incomingFields['loginemail'], 'password' => $incomingFields['loginpassword']])){
            $request->session()->regenerate();
            return redirect('/');
        }
        
           return back()->withErrors([
        'login' => 'Wrong email or password.'
    ]);
     }

    public function logout() {
        auth()->logout();
        return redirect('/');
    }

    public function updateProfile(Request $request) {
        $user = auth()->user();

        $user->name = $request->profileName;
        $user->email = $request->profileEmail;
        $user->address = $request->profileAddress;
        $user->phone_number = $request->profileNr;
        $user->city = $request->profileCity;
        $user->birthday = $request->profileBirthday;

        $user->save();

        return redirect('/profile');
    }

    public function changeProfilePic(Request $request)
{
    $request->validate([
        'changeProfilepic' => 'required|image'
    ]);

    $user = auth()->user();

    $file = $request->file('changeProfilepic');
    $filename = time() . '.' . $file->getClientOriginalExtension();

    $file->move(public_path('uploads'), $filename);

    $user->profile_pic = '/uploads/' . $filename;
    $user->save();

    return back();
}

}
