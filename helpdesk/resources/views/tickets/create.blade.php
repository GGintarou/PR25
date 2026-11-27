@extends('layouts.app')

@section('title', 'Создать обращение')

@section('content')
    <h1>Новое обращение</h1>

    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf

        <div class="form-row">
            <label for="subject">Тема обращения</label>
            <input type="text" id="subject" name="subject" value="{{ old('subject') }}">
            @error('subject')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <label for="priority">Приоритет</label>
            <select id="priority" name="priority">
                <option value="">Выберите приоритет</option>
                <option value="low" @selected(old('priority') === 'low')>low</option>
                <option value="normal" @selected(old('priority') === 'normal')>normal</option>
                <option value="high" @selected(old('priority') === 'high')>high</option>
            </select>
            @error('priority')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <label for="message">Текст сообщения</label>
            <textarea id="message" name="message" rows="5">{{ old('message') }}</textarea>
            @error('message')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Отправить</button>
    </form>

    <p><a href="{{ route('tickets.index') }}">Назад к списку</a></p>
@endsection
