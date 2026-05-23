<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Poster;

class PosterController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type', 'all');
        
        $query = Poster::where('user_id', auth()->id())->latest();
        
        if ($type && in_array($type, ['banner', 'program', 'paket'])) {
            $query->where('type', $type);
        }

        $posters = $query->paginate(10);
        
        $title = 'Poster Iklan';
        $desc = 'Management Banner / Poster di Customer App';
        
        if ($type == 'banner') {
            $title = 'Banner Utama';
            $desc = 'Manajemen Banner Carousel Atas';
        } elseif ($type == 'program') {
            $title = 'Program Layanan';
            $desc = 'Manajemen Promosi Kemitraan';
        } elseif ($type == 'paket') {
            $title = 'Paket Eksklusif';
            $desc = 'Manajemen Penawaran Eksklusif Premium';
        }

        return view('poster.index', compact('posters', 'type', 'title', 'desc'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:3072',
            'type' => 'required|in:banner,program,paket',
        ]);

        $data = $request->except(['image']);
        $data['user_id'] = auth()->id();
        
        if ($request->hasFile('image')) {
            $data['image_url'] = $request->file('image')->store('posters', 'public');
        }

        Poster::create($data);

        return back()->with('success', 'Promo/Iklan berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $poster = Poster::where('user_id', auth()->id())->findOrFail($id);
        $poster->delete();
        
        return back()->with('success', 'Berhasil dihapus.');
    }
}
