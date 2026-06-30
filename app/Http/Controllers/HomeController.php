<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\News;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        // lempar admin balik ke dashboard biar ga nyasar ke toko
        if (auth()->check() && in_array(auth()->user()->role, ['super_admin', 'admin'])) {
            return redirect()->route('admin.dashboard');
        }

        $categories = Category::all();
        $products = Product::with('category')->latest()->take(8)->get();
        $latestNews = News::latest()->take(3)->get();

        return view('home', compact('products', 'latestNews', 'categories'));
    }

    public function products(Request $request)
    {
        $categories = Category::all();
        $query = Product::with('category')->latest();

        if ($request->has('category') && $request->category != 'semua') {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        $products = $query->paginate(12);

        return view('products.index', compact('products', 'categories'));
    }
}
