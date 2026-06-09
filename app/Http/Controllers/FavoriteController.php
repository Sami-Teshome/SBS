<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    public function favorite(Request $request)
{
    Favorite::create([
        'user_id' => auth()->id(),
        'ad_id' => $request->ad_id
    ]);

    return back();
}

public function ShowFav() {

    $favorites = Favorite::with('ad')
        ->where('user_id', Auth::id())
        ->get();

    return view('favorite', compact('favorites'));
}
}
