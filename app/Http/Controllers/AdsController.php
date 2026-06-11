<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Ad;

class AdsController extends Controller
{
    public function createAd(Request $request)
{
    $incomingFields = $request->validate([
        'title' => ['required', 'min:2', 'max:40'],
        'description' => ['required', 'min:10',],
        'category_id' => ['required'],
        'price' => ['required', 'numeric'],
        'image' => ['required', 'image'],
    ]);

    $incomingFields['title'] = strip_tags($incomingFields['title']);
    $incomingFields['description'] = strip_tags($incomingFields['description']);

    $incomingFields['user_id'] = auth()->id();
    if ($request->hasFile('image')) {
    $incomingFields['image'] = $request->file('image')->store('ads', 'public');
}

    Ad::create($incomingFields);

    return redirect('/');
}

    public function save_category()
{
    return view('plaats_ad', [
        'categories' => Category::all()
    ]);
}

    public function category($id) {
        $ads =Ad::where('category_id', $id)->get();

        return view('home', compact('ads'));
    }

    public function search(Request $request) {

        $search = $request->search;

        $ads = Ad::where('title', 'like', "%{$search}%")
            ->orWhere('description', 'like', "%{$search}%")
            ->get();

        return view('search-results', compact('ads', 'search'));
    }

    public function myAds() {

        $ads = Auth::user()->ads;

        return view('my_ads', compact('ads'));
    }
}
