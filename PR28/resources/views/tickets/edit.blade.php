@extends('layouts.tickets')

@section('content')
    <h1>Редактировать заявку #{{ $ticket->id }}</h1>

    <form method="POST" action="{{ route('tickets.update', $ticket) }}">
        @csrf
        @method('PATCH')

        <label for="subject">Тема</label>
        <input type="text" id="subject" name="subject" value="{{ old('subject', $ticket->subject) }}">
        @error('subject')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="message">Сообщение</label>
        <textarea id="message" name="message" rows="5">{{ old('message', $ticket->message) }}</textarea>
        @error('message')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Сохранить</button>
    </form>
@endsection
