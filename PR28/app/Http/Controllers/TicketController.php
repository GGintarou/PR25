<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $tickets = Ticket::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'min:3', 'max:80'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $ticket = new Ticket($data);
        $ticket->user_id = $request->user()->id;
        $ticket->save();

        return redirect()->route('tickets.show', $ticket);
    }

    public function show(Ticket $ticket)
    {
        Gate::authorize('view', $ticket);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        Gate::authorize('update', $ticket);

        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        Gate::authorize('update', $ticket);

        $data = $request->validate([
            'subject' => ['required', 'string', 'min:3', 'max:80'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $ticket->update($data);

        return redirect()->route('tickets.show', $ticket);
    }
}
