<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\FavoriteController;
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
}
