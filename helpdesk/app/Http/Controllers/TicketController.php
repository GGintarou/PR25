<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $priority = $request->query('priority');
        if ($priority !== null && !is_string($priority)) {
            abort(400, 'Некорректный формат параметра priority.');
        }

        $allowed = ['low', 'normal', 'high'];
        if ($priority !== null && $priority !== '' && !in_array($priority, $allowed, true)) {
            abort(400, 'Неизвестный приоритет.');
        }

        $tickets = $request->session()->get('tickets', []);

        if ($priority !== null && $priority !== '') {
            $tickets = array_values(array_filter($tickets, function (array $ticket) use ($priority): bool {
                return $ticket['priority'] === $priority;
            }));
        }

        return view('tickets.index', [
            'tickets' => $tickets,
            'selectedPriority' => $priority ?? '',
        ]);
    }

    public function create(): View
    {
        return view('tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'min:3', 'max:80'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
            'priority' => ['required', 'in:low,normal,high'],
        ]);

        $tickets = $request->session()->get('tickets', []);
        $id = $tickets === [] ? 1 : max(array_column($tickets, 'id')) + 1;
        $tickets[] = ['id' => $id] + $data;
        $request->session()->put('tickets', $tickets);

        return redirect()->route('tickets.show', ['id' => $id]);
    }

    public function show(Request $request, int $id): View
    {
        $tickets = $request->session()->get('tickets', []);
        $found = null;

        foreach ($tickets as $ticket) {
            if ($ticket['id'] === $id) {
                $found = $ticket;
                break;
            }
        }

        if ($found === null) {
            abort(404, 'Обращение не найдено.');
        }

        return view('tickets.show', [
            'ticket' => $found,
        ]);
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $tickets = $request->session()->get('tickets', []);
        $updated = array_values(array_filter($tickets, function (array $ticket) use ($id): bool {
            return $ticket['id'] !== $id;
        }));

        $request->session()->put('tickets', $updated);

        return redirect()->route('tickets.index');
    }

    public function data(Request $request): JsonResponse
    {
        $tickets = $request->session()->get('tickets', []);

        return response()->json($tickets);
    }
}
