<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Ad;

class AdsController extends Controller
{
    public function createAd(Request $request)
{
    $incomingFields = $request->validate([
        'title' => ['required', 'min:4', 'max:20'],
        'description' => ['required', 'min:20', 'max:500'],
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

    public function create()
{
    return view('plaats_ad', [
        'categories' => Category::all()
    ]);
}
    public function search(Request $request) {

        $search = $request->search;

        $ads = Ad::where('title', 'like', "%{$search}%")
            ->orWhere('description', 'like', "%{$search}%")
            ->get();

        return view('search-results', compact('ads', 'search'));
    }
}
