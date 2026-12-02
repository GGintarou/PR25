@extends('layouts.tickets')

@section('content')
    <h1>Мои заявки</h1>

    @forelse ($tickets as $ticket)
        <div class="card">
            <h3>
                <a href="{{ route('tickets.show', $ticket) }}">
                    #{{ $ticket->id }} — {{ $ticket->subject }}
                </a>
            </h3>
            <p>{{ $ticket->message }}</p>
        </div>
    @empty
        <p>У вас пока нет заявок.</p>
    @endforelse
@endsection
