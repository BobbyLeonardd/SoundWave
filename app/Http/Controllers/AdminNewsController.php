<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AdminNewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->get();
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('assets/images/news'), $imageName);
        }

        News::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'image' => $imageName
        ]);

        return redirect()->route('admin.news')->with('success', 'Berita berhasil diposting!');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);

        if ($news->image) {
            $path = public_path('assets/images/news/' . $news->image);
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $news->delete();
        return redirect()->back()->with('success', 'Berita dihapus!');
    }
}