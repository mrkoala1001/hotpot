<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Odp;

class OdpController extends Controller
{
    public function index()
    {
        $odps = Odp::where('user_id', auth()->id())->latest()->paginate(10);
        return view('odp.index', compact('odps'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'port_total' => 'numeric'
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        Odp::create($data);

        return back()->with('success', 'Data ODP berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $odp = Odp::where('user_id', auth()->id())->findOrFail($id);
        $odp->delete();

        return back()->with('success', 'Data ODP berhasil dihapus.');
    }
}
