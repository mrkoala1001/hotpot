<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\InventoryCategory;

class InventoryController extends Controller
{
    public function index()
    {
        $categories = InventoryCategory::where('user_id', auth()->id())->get();
        $inventories = Inventory::where('user_id', auth()->id())->with('category')->latest()->paginate(10);
        return view('inventory.index', compact('inventories', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:inventory_categories,id'
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        Inventory::create($data);

        return back()->with('success', 'Item Inventory berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $inventory = Inventory::where('user_id', auth()->id())->findOrFail($id);
        $inventory->delete();

        return back()->with('success', 'Item berhasil dihapus.');
    }

    public function categories()
    {
        $categories = InventoryCategory::where('user_id', auth()->id())->latest()->paginate(10);
        return view('inventory.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        $data = $request->all();
        $data['user_id'] = auth()->id();
        InventoryCategory::create($data);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroyCategory($id)
    {
        $category = InventoryCategory::where('user_id', auth()->id())->findOrFail($id);
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
