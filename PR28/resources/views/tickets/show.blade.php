@extends('layouts.tickets')

@section('content')
    <h1>Заявка #{{ $ticket->id }}</h1>

    <div class="card">
        <h2>{{ $ticket->subject }}</h2>
        <p>{{ $ticket->message }}</p>

        @can('update', $ticket)
            <a href="{{ route('tickets.edit', $ticket) }}">Редактировать</a>
        @endcan
    </div>
@endsection
