<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = session()->get('wishlist', []);

        $products = Product::with('category')
            ->whereIn('id', $wishlist)
            ->latest()
            ->get();

        return view('wishlist', compact('products'));
    }

    public function toggle(Product $product)
    {
        $wishlist = session()->get('wishlist', []);

        if (in_array($product->id, $wishlist)) {
            $wishlist = array_values(array_diff($wishlist, [$product->id]));
            $message = 'Produk dihapus dari wishlist.';
        } else {
            $wishlist[] = $product->id;
            $message = 'Produk disimpan ke wishlist.';
        }

        session()->put('wishlist', $wishlist);

        return redirect()->back()->with('success', $message);
    }
}
