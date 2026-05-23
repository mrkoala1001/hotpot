<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerTicket;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = CustomerTicket::where('user_id', auth()->id())->latest()->paginate(10);
        return view('ticket.index', compact('tickets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        CustomerTicket::create($data);

        return back()->with('success', 'Tiket berhasil dibuat.');
    }

    public function updateStatus(Request $request, $id)
    {
        $ticket = CustomerTicket::where('user_id', auth()->id())->findOrFail($id);
        $ticket->update(['status' => $request->status]);

        return back()->with('success', 'Status tiket berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $ticket = CustomerTicket::where('user_id', auth()->id())->findOrFail($id);
        $ticket->delete();

        return back()->with('success', 'Tiket berhasil dihapus.');
    }
}
