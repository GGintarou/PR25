@extends('layouts.tickets')

@section('content')
    <h1>Создать заявку</h1>

    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf

        <label for="subject">Тема</label>
        <input type="text" id="subject" name="subject" value="{{ old('subject') }}">
        @error('subject')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="message">Сообщение</label>
        <textarea id="message" name="message" rows="5">{{ old('message') }}</textarea>
        @error('message')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Отправить</button>
    </form>
@endsection
