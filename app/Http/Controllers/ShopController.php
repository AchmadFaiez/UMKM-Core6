<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Shop; 

class ShopController extends Controller
{
    public function index()
    {
        $shop = auth()->user()->shop;

        return view('dashboard', compact('shop'));
    }

    public function store(Request $request)
    {
        $slug = Str::slug($request->name) . '-' . auth()->id();

        auth()->user()->shop()->create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'phone_number' => $request->phone_number,
            'template_id' => 1
        ]);

        return back();
    }

    
    public function show(string $slug)
    {
        
        $shop = Shop::with('products')->where('slug', $slug)->firstOrFail();

        
        return view('templates.' . $shop->template_id, compact('shop'));
    }

    
    public function home(string $slug)
    {
        $shop = Shop::where('slug', $slug)->firstOrFail();
        return view('templates.home', compact('shop'));
    }

    
    public function catalog(string $slug)
    {
        $shop = Shop::with('products')->where('slug', $slug)->firstOrFail();
        return view('templates.' . $shop->template_id, compact('shop'));
    }
}
