<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function create()
    {
        return view('product-create');
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'image'       => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        
        return DB::transaction(function () use ($request) {
            
            $imagePath = null;

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                
                
                $filename = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
                
                
                $file->storeAs('public/images/products', $filename);
                
                $imagePath = 'storage/images/products/' . $filename;
            } else {
                
                return redirect()->back()->withErrors(['image' => 'Gambar produk wajib diunggah.']);
            }

            
            Product::create([
                'name'        => $request->name,
                'price'       => $request->price,
                'description' => $request->description,
                'image'       => $imagePath,
            ]);

            return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
        });
    }

    
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        
        
        if ($product->shop_id !== auth()->user()->shop->id) {
            abort(403, 'Akses ditolak.');
        }

        return view('product-edit', compact('product'));
    }

    
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->shop_id !== auth()->user()->shop->id) {
            abort(403, 'Akses ditolak.');
        }

        
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        return DB::transaction(function () use ($request, $product) {
            $imagePath = $product->image; 

            if ($request->hasFile('image')) {
                
                if ($product->image && Storage::exists(str_replace('storage/', 'public/', $product->image))) {
                    Storage::delete(str_replace('storage/', 'public/', $product->image));
                }

                
                $file = $request->file('image');
                $filename = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
                $file->storeAs('public/images/products', $filename);
                $imagePath = 'storage/images/products/' . $filename;
            }

            
            $product->update([
                'name'        => $request->name,
                'price'       => $request->price,
                'description' => $request->description,
                'image'       => $imagePath,
            ]);

            return redirect()->route('dashboard')->with('success', 'Produk berhasil diperbarui!');
        });
    }

    
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->shop_id !== auth()->user()->shop->id) {
            abort(403, 'Akses ditolak.');
        }

        
        if ($product->image && Storage::exists(str_replace('storage/', 'public/', $product->image))) {
            Storage::delete(str_replace('storage/', 'public/', $product->image));
        }

        
        $product->delete();

        return redirect()->route('dashboard')->with('success', 'Produk berhasil dihapus!');
    }
}